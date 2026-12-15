<?php

namespace Tests\Feature;

use App\Models\ChildProfile;
use App\Models\Notification;
use App\Models\NotificationRecipient;
use App\Models\ScreeningAssessment;
use App\Models\User;
use App\Services\NotificationWriter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_high_risk_notifies_parent_and_ngo_independently(): void
    {
        $parent = User::factory()->create();
        $ngo = User::factory()->create();
        $ngo->forceFill(['is_admin' => true])->save();
        $other = User::factory()->create();
        $child = ChildProfile::create(['user_id' => $parent->id, 'name' => 'Demo child']);
        $this->actingAs($parent)->post(route('screening.store'), ['child_profile_id' => $child->id, 'score' => 9])->assertRedirect();
        $assessment = ScreeningAssessment::firstOrFail();
        $this->assertSame('high', $assessment->risk_level);
        $alert = Notification::where('type', 'alert')->firstOrFail();
        $this->assertDatabaseHas('notification_recipients', ['notification_id'=>$alert->id,'user_id'=>$parent->id]);
        $this->assertDatabaseHas('notification_recipients', ['notification_id'=>$alert->id,'user_id'=>$ngo->id]);
        $this->assertDatabaseMissing('notification_recipients', ['notification_id'=>$alert->id,'user_id'=>$other->id]);
        $ngoRecipient = $alert->recipients()->where('user_id',$ngo->id)->firstOrFail();
        $this->actingAs($ngo)->get(route('notifications.show',$ngoRecipient))->assertOk()->assertSee('Print assessment');
        $this->patch(route('notifications.update',$ngoRecipient), ['action'=>'read'])->assertRedirect();
        $this->assertNotNull($ngoRecipient->fresh()->read_at);
        $this->assertNull($alert->recipients()->where('user_id',$parent->id)->firstOrFail()->read_at);
        $this->get(route('screening.show',$assessment).'?print=1')->assertOk()->assertSee('Screening assessment report');
        $this->actingAs($other)->get(route('notifications.show',$ngoRecipient))->assertForbidden();
        $this->patch(route('notifications.update',$ngoRecipient), ['action'=>'read'])->assertForbidden();
        $this->get(route('screening.show',$assessment))->assertForbidden();
    }

    public function test_ngo_follow_up_goes_only_to_selected_parent(): void
    {
        $parent = User::factory()->create();
        $other = User::factory()->create();
        $ngo = User::factory()->create();
        $ngo->forceFill(['is_admin'=>true])->save();
        $data = ['user_id'=>$parent->id,'title'=>'Follow-up','message'=>'Please consult a professional.'];
        $this->actingAs($parent)->post(route('notifications.store'),$data)->assertForbidden();
        $this->actingAs($ngo)->post(route('notifications.store'),$data)->assertRedirect(route('notifications.index'));
        $recipient = NotificationRecipient::firstOrFail();
        $this->assertSame($parent->id,$recipient->user_id);
        $this->actingAs($other)->get(route('notifications.index'))->assertOk()->assertDontSee('Please consult a professional.');
        $this->actingAs($parent)->get(route('notifications.index'))->assertOk()->assertSee('Please consult a professional.');
        $this->patch(route('notifications.update',$recipient),['action'=>'archive'])->assertRedirect();
        $this->get(route('notifications.index',['filter'=>'history']))->assertOk()->assertSee('Please consult a professional.');
    }

    public function test_low_medium_results_do_not_alert_ngo_and_reminder_is_not_duplicated(): void
    {
        $parent = User::factory()->create();
        $ngo = User::factory()->create();
        $ngo->forceFill(['is_admin'=>true])->save();
        $child = ChildProfile::create(['user_id'=>$parent->id,'name'=>'Demo child']);
        $this->actingAs($parent)->post(route('screening.store'),['child_profile_id'=>$child->id,'score'=>2])->assertRedirect();
        $this->post(route('screening.store'),['child_profile_id'=>$child->id,'score'=>5,'reminder_due_at'=>today()->toDateString()])->assertRedirect();
        $this->assertDatabaseCount('notifications',2);
        $this->assertDatabaseMissing('notification_recipients',['user_id'=>$ngo->id]);
        $writer = app(NotificationWriter::class);
        $this->assertSame(1,$writer->sendDueReminders());
        $this->assertSame(0,$writer->sendDueReminders());
        $this->get(route('notifications.index',['filter'=>'reminder']))->assertOk()->assertSee('Assessment Reminder');
        $this->patch(route('notifications.readAll'))->assertRedirect();
        $this->assertSame(0,$parent->notificationRecipients()->whereNull('read_at')->count());
    }
}
