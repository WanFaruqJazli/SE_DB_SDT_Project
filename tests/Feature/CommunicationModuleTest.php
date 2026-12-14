<?php

namespace Tests\Feature;

use App\Models\ChildProfile;
use App\Models\CommunicationBoard;
use App\Models\VisualIcon;
use App\Services\CommunicationAssistanceService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\Feature\Concerns\UsesAwareSchema;
use Tests\TestCase;

class CommunicationModuleTest extends TestCase
{
    use UsesAwareSchema;

    private const PNG = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==';

    private const JPG = '/9j/4AAQSkZJRgABAQEASABIAAD/2wBDAP//////////////////////////////////////////////////////////////////////////////////////wgALCAABAAEBAREA/8QAFBABAAAAAAAAAAAAAAAAAAAAAP/aAAgBAQABPxA=';

    protected function setUp(): void
    {
        $this->useInMemoryDatabase();
        parent::setUp();
        $this->createAwareSchema();
        Storage::fake(CommunicationAssistanceService::DISK);
    }

    private function upload(string $name, string $bytes): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'icon');
        file_put_contents($path, $bytes);

        return new UploadedFile($path, $name, null, UPLOAD_ERR_OK, true);
    }

    private function png(string $name = 'drink.png'): UploadedFile
    {
        return $this->upload($name, base64_decode(self::PNG));
    }

    private function jpg(string $name = 'drink.jpg'): UploadedFile
    {
        return $this->upload($name, base64_decode(self::JPG));
    }

    private function family(): array
    {
        $p1 = $this->makeParent('parent_one', 'P001');
        $p2 = $this->makeParent('parent_two', 'P002', '019-8887777');
        $ali = $this->makeChild('P001', 'Ali', 'IC-ALI');
        $mei = $this->makeChild('P002', 'Mei', 'IC-MEI');

        return compact('p1', 'p2', 'ali', 'mei');
    }

    private function boardFor(int $childId, string $name = 'Board'): CommunicationBoard
    {
        $child = ChildProfile::findOrFail($childId);

        return app(CommunicationAssistanceService::class)->createBoard($child, $name);
    }

    private function iconPayload(array $overrides = []): array
    {
        return array_merge([
            'icon_label' => 'Drink Water',
            'audio_text' => 'I want to drink water.',
            'category' => 'Food',
            'image' => $this->png(),
        ], $overrides);
    }

    private function backdate(CommunicationBoard $board, string $when = '2026-01-01 08:00:00'): void
    {
        DB::table('communication_boards')->where('board_id', $board->board_id)->update(['last_updated' => $when]);
    }

    public function test_guest_access_is_blocked(): void
    {
        $this->get(route('communication.index'))->assertRedirect(route('login'));
        $this->get(route('communication.child'))->assertRedirect(route('login'));
        $this->post(route('communication.boards.store', 1))->assertRedirect(route('login'));
        $this->get(route('communication.child.speak', 1))->assertRedirect(route('login'));
    }

    public function test_admin_cannot_use_parent_communication_pages(): void
    {
        $admin = $this->makeAdmin();
        $this->actingAs($admin)->get(route('communication.index'))->assertForbidden();
        $this->actingAs($admin)->get(route('communication.child'))->assertForbidden();
    }

    public function test_parent_sees_only_their_own_children(): void
    {
        ['p1' => $p1] = $this->family();

        $this->actingAs($p1)->get(route('communication.index'))
            ->assertOk()->assertSee('Ali')->assertDontSee('Mei')->assertSee('Enable Communication Assistance');
    }

    public function test_parent_can_create_board_with_default_icons(): void
    {
        ['p1' => $p1, 'ali' => $ali] = $this->family();

        $response = $this->actingAs($p1)->post(route('communication.boards.store', $ali), ['board_name' => "Ali's Daily Board"]);

        $board = CommunicationBoard::where('child_id', $ali)->firstOrFail();
        $response->assertRedirect(route('communication.boards.show', $board->board_id))->assertSessionHas('success');

        $this->assertSame("Ali's Daily Board", $board->board_name);
        $this->assertNotNull($board->last_updated);
        $defaults = VisualIcon::where('board_id', $board->board_id)->where('is_custom', false)->count();
        $this->assertGreaterThanOrEqual(1, $defaults);
        $this->assertSame(count(CommunicationAssistanceService::DEFAULT_ICONS), $defaults);
        $this->assertTrue(VisualIcon::where('board_id', $board->board_id)->get()->every(fn ($i) => $i->icon_label && $i->image_path && $i->audio_text && $i->category));

        $this->actingAs($p1)->get(route('communication.boards.show', $board->board_id))
            ->assertOk()->assertSee('Ali&#039;s Daily Board', false)->assertSee('Water')->assertSee('Default icon');
    }

    public function test_default_board_name_is_used_when_blank(): void
    {
        ['p1' => $p1, 'ali' => $ali] = $this->family();

        $this->actingAs($p1)->post(route('communication.boards.store', $ali), ['board_name' => '']);

        $this->assertSame("Ali's Daily Board", CommunicationBoard::where('child_id', $ali)->value('board_name'));
    }

    public function test_duplicate_boards_are_prevented(): void
    {
        ['p1' => $p1, 'ali' => $ali] = $this->family();

        $this->actingAs($p1)->post(route('communication.boards.store', $ali))->assertRedirect();
        $this->actingAs($p1)->post(route('communication.boards.store', $ali))
            ->assertRedirect(route('communication.index'))
            ->assertSessionHasErrors('board');

        $this->assertSame(1, CommunicationBoard::where('child_id', $ali)->count());
    }

    public function test_parent_cannot_create_board_for_another_parents_child(): void
    {
        ['p1' => $p1, 'mei' => $mei] = $this->family();

        $this->actingAs($p1)->post(route('communication.boards.store', $mei))->assertNotFound();
        $this->assertSame(0, CommunicationBoard::count());
    }

    public function test_parent_can_upload_valid_jpg_icon(): void
    {
        ['p1' => $p1, 'ali' => $ali] = $this->family();
        $board = $this->boardFor($ali);

        $this->actingAs($p1)
            ->post(route('communication.icons.store', $board->board_id), $this->iconPayload(['image' => $this->jpg()]))
            ->assertRedirect(route('communication.boards.show', $board->board_id))
            ->assertSessionHasNoErrors();

        $icon = VisualIcon::where('board_id', $board->board_id)->where('is_custom', true)->firstOrFail();
        $this->assertSame('Drink Water', $icon->icon_label);
        $this->assertSame('I want to drink water.', $icon->audio_text);
        $this->assertSame('Food', $icon->category);
        $this->assertStringStartsWith('communication/icons/board-'.$board->board_id.'/', $icon->image_path);
        $this->assertStringEndsWith('.jpg', $icon->image_path);
        Storage::disk('local')->assertExists($icon->image_path);
    }

    public function test_parent_can_upload_valid_png_icon_with_unique_filenames(): void
    {
        ['p1' => $p1, 'ali' => $ali] = $this->family();
        $board = $this->boardFor($ali);

        $this->actingAs($p1)->post(route('communication.icons.store', $board->board_id), $this->iconPayload(['image' => $this->png('same.png')]))->assertSessionHasNoErrors();
        $this->actingAs($p1)->post(route('communication.icons.store', $board->board_id), $this->iconPayload(['icon_label' => 'Juice', 'image' => $this->png('same.png')]))->assertSessionHasNoErrors();

        $paths = VisualIcon::where('board_id', $board->board_id)->where('is_custom', true)->pluck('image_path');
        $this->assertCount(2, $paths);
        $this->assertCount(2, $paths->unique());
        $paths->each(function ($p) {
            Storage::disk('local')->assertExists($p);
            $this->assertStringEndsWith('.png', $p);
            $this->assertStringNotContainsString('same', $p);
        });
    }

    public function test_invalid_image_formats_are_rejected(): void
    {
        ['p1' => $p1, 'ali' => $ali] = $this->family();
        $board = $this->boardFor($ali);

        $bad = [
            'text file' => $this->upload('notes.txt', 'hello world'),
            'gif' => $this->upload('picture.gif', base64_decode('R0lGODlhAQABAIAAAP///wAAACH5BAEAAAAALAAAAAABAAEAAAICRAEAOw==')),
            'php disguised as png' => $this->upload('fake.png', '<?php echo "not an image"; ?>'),
            'svg' => $this->upload('vector.svg', '<svg xmlns="http://www.w3.org/2000/svg"/>'),
        ];

        foreach ($bad as $case => $file) {
            $this->actingAs($p1)
                ->post(route('communication.icons.store', $board->board_id), $this->iconPayload(['image' => $file]))
                ->assertSessionHasErrors('image');
            $this->assertSame(0, VisualIcon::where('is_custom', true)->count(), "'{$case}' must not be stored");
        }

        $this->assertSame(0, VisualIcon::where('board_id', $board->board_id)->where('is_custom', true)->count());
        $this->assertEmpty(Storage::disk('local')->allFiles());

        $this->actingAs($p1)
            ->post(route('communication.icons.store', $board->board_id), $this->iconPayload(['image' => $this->upload('drink.exe', base64_decode(self::PNG))]))
            ->assertSessionHasNoErrors();
        $this->assertStringEndsWith('.png', VisualIcon::where('is_custom', true)->value('image_path'));
    }

    public function test_empty_uploads_are_rejected(): void
    {
        ['p1' => $p1, 'ali' => $ali] = $this->family();
        $board = $this->boardFor($ali);

        $this->actingAs($p1)->post(route('communication.icons.store', $board->board_id), $this->iconPayload(['image' => null]))
            ->assertSessionHasErrors('image');
        $this->actingAs($p1)->post(route('communication.icons.store', $board->board_id), $this->iconPayload(['image' => $this->upload('empty.png', '')]))
            ->assertSessionHasErrors(['image' => 'The picture cannot be empty.']);
        $this->actingAs($p1)->post(route('communication.icons.store', $board->board_id), $this->iconPayload(['icon_label' => '', 'audio_text' => '', 'category' => '']))
            ->assertSessionHasErrors(['icon_label', 'audio_text', 'category']);

        $this->assertSame(0, VisualIcon::where('is_custom', true)->count());
    }

    public function test_parent_can_edit_custom_icon_and_board_last_updated_changes(): void
    {
        ['p1' => $p1, 'ali' => $ali] = $this->family();
        $board = $this->boardFor($ali);
        $this->actingAs($p1)->post(route('communication.icons.store', $board->board_id), $this->iconPayload());
        $icon = VisualIcon::where('is_custom', true)->firstOrFail();
        $oldPath = $icon->image_path;
        $this->backdate($board);

        $this->actingAs($p1)->get(route('communication.icons.edit', $icon->icon_id))->assertOk()->assertSee('Drink Water');

        $this->actingAs($p1)
            ->put(route('communication.icons.update', $icon->icon_id), [
                'icon_label' => 'Cold Water', 'audio_text' => 'I want cold water please.', 'category' => 'Drinks', 'image' => $this->jpg(),
            ])
            ->assertRedirect(route('communication.boards.show', $board->board_id))
            ->assertSessionHasNoErrors();

        $icon->refresh();
        $this->assertSame('Cold Water', $icon->icon_label);
        $this->assertSame('Drinks', $icon->category);
        $this->assertNotSame($oldPath, $icon->image_path);
        Storage::disk('local')->assertMissing($oldPath);
        Storage::disk('local')->assertExists($icon->image_path);
        $this->assertTrue($board->fresh()->last_updated->greaterThan(now()->subMinute()));

        $this->actingAs($p1)->put(route('communication.icons.update', $icon->icon_id), ['icon_label' => 'Water', 'audio_text' => 'Water please.', 'category' => 'Drinks'])
            ->assertSessionHasNoErrors();
        Storage::disk('local')->assertExists($icon->fresh()->image_path);
    }

    public function test_parent_can_delete_custom_icon_and_its_file(): void
    {
        ['p1' => $p1, 'ali' => $ali] = $this->family();
        $board = $this->boardFor($ali);
        $this->actingAs($p1)->post(route('communication.icons.store', $board->board_id), $this->iconPayload());
        $icon = VisualIcon::where('is_custom', true)->firstOrFail();
        $this->backdate($board);

        $this->actingAs($p1)->delete(route('communication.icons.destroy', $icon->icon_id))
            ->assertRedirect(route('communication.boards.show', $board->board_id))
            ->assertSessionHas('success');

        $this->assertNull(VisualIcon::find($icon->icon_id));
        Storage::disk('local')->assertMissing($icon->image_path);
        $this->assertTrue($board->fresh()->last_updated->greaterThan(now()->subMinute()));
        $this->assertGreaterThanOrEqual(1, VisualIcon::where('board_id', $board->board_id)->count(), 'Board must never become empty');
    }

    public function test_delete_confirmation_is_safe_for_labels_with_quotes(): void
    {
        ['p1' => $p1, 'ali' => $ali] = $this->family();
        $board = $this->boardFor($ali);
        $label = 'Mum\'s "Car" </script><b>';
        $this->actingAs($p1)->post(route('communication.icons.store', $board->board_id), $this->iconPayload(['icon_label' => $label]))
            ->assertSessionHasNoErrors();

        $html = $this->actingAs($p1)->get(route('communication.boards.show', $board->board_id))->assertOk()->getContent();

        preg_match_all('/onsubmit="([^"]*)"/', $html, $matches);
        $this->assertCount(1, $matches[1]);
        $handler = html_entity_decode($matches[1][0], ENT_QUOTES | ENT_HTML5);

        $this->assertMatchesRegularExpression("/^return confirm\\('[^']*'\\);$/", $handler);
        $this->assertStringNotContainsString('</script>', $handler);
        $this->assertStringNotContainsString('<b>', $handler);
        $this->assertStringContainsString('Mum\\u0027s', $handler);
    }

    public function test_renaming_board_refreshes_last_updated(): void
    {
        ['p1' => $p1, 'ali' => $ali] = $this->family();
        $board = $this->boardFor($ali);
        $this->backdate($board);

        $this->actingAs($p1)->patch(route('communication.boards.update', $board->board_id), ['board_name' => 'Ali Talks'])
            ->assertRedirect()->assertSessionHasNoErrors();

        $fresh = $board->fresh();
        $this->assertSame('Ali Talks', $fresh->board_name);
        $this->assertTrue($fresh->last_updated->greaterThan(now()->subMinute()));

        $this->actingAs($p1)->patch(route('communication.boards.update', $board->board_id), ['board_name' => ''])->assertSessionHasErrors('board_name');
    }

    public function test_default_icons_cannot_be_edited_or_deleted(): void
    {
        ['p1' => $p1, 'ali' => $ali] = $this->family();
        $board = $this->boardFor($ali);
        $default = VisualIcon::where('board_id', $board->board_id)->where('is_custom', false)->firstOrFail();

        $this->actingAs($p1)->delete(route('communication.icons.destroy', $default->icon_id))->assertForbidden();
        $this->actingAs($p1)->get(route('communication.icons.edit', $default->icon_id))->assertForbidden();
        $this->actingAs($p1)->put(route('communication.icons.update', $default->icon_id), [
            'icon_label' => 'Hacked', 'audio_text' => 'x', 'category' => 'Food',
        ])->assertForbidden();

        $this->assertSame($default->icon_label, $default->fresh()->icon_label);
    }

    public function test_child_can_view_board_and_get_text_to_speech(): void
    {
        ['p1' => $p1, 'ali' => $ali] = $this->family();
        $board = $this->boardFor($ali, 'Ali Board');
        $water = VisualIcon::where('board_id', $board->board_id)->where('icon_label', 'Water')->firstOrFail();

        $this->actingAs($p1)->get(route('communication.child'))->assertRedirect(route('communication.child.board', $ali));

        $this->actingAs($p1)->get(route('communication.child.board', $ali))
            ->assertOk()
            ->assertSee('Water')
            ->assertSee('data-speak-url="'.route('communication.child.speak', $water->icon_id).'"', false)
            ->assertSee('speechSynthesis', false)
            ->assertSee('Voice is not available on this device')
            ->assertDontSee('Delete')
            ->assertDontSee('Add icon');

        $this->actingAs($p1)->getJson(route('communication.child.speak', $water->icon_id))
            ->assertOk()
            ->assertExactJson(['icon_id' => $water->icon_id, 'icon_label' => 'Water', 'audio_text' => 'I want to drink water.']);
    }

    public function test_child_mode_is_read_only(): void
    {
        ['p1' => $p1, 'ali' => $ali] = $this->family();
        $this->boardFor($ali);
        $icon = VisualIcon::firstOrFail();

        $this->actingAs($p1)->post(route('communication.child.board', $ali))->assertStatus(405);
        $this->actingAs($p1)->delete(route('communication.child.speak', $icon->icon_id))->assertStatus(405);
        $this->actingAs($p1)->put('/communication/child/icons/'.$icon->icon_id, ['icon_label' => 'x'])->assertNotFound();
        $this->assertSame(count(CommunicationAssistanceService::DEFAULT_ICONS), VisualIcon::count());
    }

    public function test_parent_cannot_access_another_parents_board(): void
    {
        ['p1' => $p1, 'mei' => $mei] = $this->family();
        $meiBoard = $this->boardFor($mei);
        $meiIcon = VisualIcon::where('board_id', $meiBoard->board_id)->firstOrFail();

        $this->actingAs($p1)->get(route('communication.boards.show', $meiBoard->board_id))->assertNotFound();
        $this->actingAs($p1)->patch(route('communication.boards.update', $meiBoard->board_id), ['board_name' => 'Mine now'])->assertNotFound();
        $this->actingAs($p1)->get(route('communication.icons.create', $meiBoard->board_id))->assertNotFound();
        $this->actingAs($p1)->get(route('communication.child.board', $mei))->assertNotFound();
        $this->actingAs($p1)->get(route('communication.child.speak', $meiIcon->icon_id))->assertNotFound();
        $this->assertNotSame('Mine now', $meiBoard->fresh()->board_name);
    }

    public function test_parent_cannot_modify_another_parents_icons(): void
    {
        ['p1' => $p1, 'p2' => $p2, 'mei' => $mei] = $this->family();
        $meiBoard = $this->boardFor($mei);
        $this->actingAs($p2)->post(route('communication.icons.store', $meiBoard->board_id), $this->iconPayload());
        $meiIcon = VisualIcon::where('is_custom', true)->firstOrFail();

        $this->actingAs($p1)->post(route('communication.icons.store', $meiBoard->board_id), $this->iconPayload())->assertNotFound();
        $this->actingAs($p1)->get(route('communication.icons.edit', $meiIcon->icon_id))->assertNotFound();
        $this->actingAs($p1)->put(route('communication.icons.update', $meiIcon->icon_id), ['icon_label' => 'x', 'audio_text' => 'x', 'category' => 'Food'])->assertNotFound();
        $this->actingAs($p1)->delete(route('communication.icons.destroy', $meiIcon->icon_id))->assertNotFound();
        $this->actingAs($p1)->get(route('communication.icons.image', $meiIcon->icon_id))->assertNotFound();

        $this->assertSame('Drink Water', $meiIcon->fresh()->icon_label);
        Storage::disk('local')->assertExists($meiIcon->image_path);

        $this->actingAs($p2)->get(route('communication.icons.image', $meiIcon->icon_id))->assertOk();
    }

    public function test_category_filtering(): void
    {
        ['p1' => $p1, 'ali' => $ali] = $this->family();
        $board = $this->boardFor($ali);
        $service = app(CommunicationAssistanceService::class);

        $drinks = $service->iconsInCategory($board->board_id, 'Drinks');
        $this->assertSame(['Milk', 'Water'], $drinks->pluck('icon_label')->all());
        $this->assertTrue($drinks->every(fn ($i) => $i->category === 'Drinks'));

        $all = $service->iconsOnBoard($board->board_id);
        $cats = $all->pluck('category')->all();
        $sorted = $cats;
        sort($sorted);
        $this->assertSame($sorted, $cats, 'Icons must be ordered by category');

        $this->actingAs($p1)->get(route('communication.child.board', [$ali, 'category' => 'Feelings']))
            ->assertOk()->assertSee('Happy')->assertSee('Sad')->assertDontSee('aria-label="Water"', false);

        $this->actingAs($p1)->get(route('communication.boards.show', [$board->board_id, 'category' => 'Toilet']))
            ->assertOk()->assertSee('Toilet')->assertDontSee('>Milk<', false);
    }

    public function test_icon_count_queries(): void
    {
        ['p1' => $p1, 'ali' => $ali] = $this->family();
        $board = $this->boardFor($ali);
        $service = app(CommunicationAssistanceService::class);
        $defaults = count(CommunicationAssistanceService::DEFAULT_ICONS);

        $this->assertSame($defaults, $service->iconCount($board->board_id));

        $this->actingAs($p1)->post(route('communication.icons.store', $board->board_id), $this->iconPayload(['category' => 'Food']));
        $this->actingAs($p1)->post(route('communication.icons.store', $board->board_id), $this->iconPayload(['icon_label' => 'Rice', 'category' => 'Food']));
        $this->actingAs($p1)->post(route('communication.icons.store', $board->board_id), $this->iconPayload(['icon_label' => 'Swing', 'category' => 'Activities']));

        $this->assertSame($defaults + 3, $service->iconCount($board->board_id));
        $this->assertSame(['Activities' => 1, 'Food' => 2], $service->customIconCountsByCategory($board->board_id)->all());

        $custom = $service->customIconsForParent('P001');
        $this->assertCount(3, $custom);
        $this->assertTrue($custom->every(fn ($i) => $i->is_custom && $i->c_name === 'Ali'));
        $this->assertCount(0, $service->customIconsForParent('P002'));

        $this->actingAs($p1)->get(route('communication.custom_icons'))->assertOk()->assertSee('Swing')->assertSee('Rice');

        $this->assertSame($board->board_id, $service->boardForChild($ali)->board_id);
        $this->assertSame('I want to drink water.', $service->audioText(VisualIcon::where('icon_label', 'Water')->value('icon_id')));
    }

    public function test_recently_updated_board_query(): void
    {
        ['p1' => $p1, 'ali' => $ali, 'mei' => $mei] = $this->family();
        $recent = $this->boardFor($ali, 'Recent');
        $old = $this->boardFor($mei, 'Old');
        $this->backdate($old, now()->subDays(45)->toDateTimeString());

        $service = app(CommunicationAssistanceService::class);
        $this->assertSame(['Recent'], $service->boardsUpdatedWithin(30)->pluck('board_name')->all());
        $this->assertSame([], $service->boardsUpdatedWithin(30, 'P002')->pluck('board_name')->all());
        $this->assertSame(['Old', 'Recent'], $service->boardsUpdatedWithin(60)->pluck('board_name')->sort()->values()->all());

        $this->actingAs($p1)->get(route('communication.index'))->assertOk()->assertSee('Recently updated boards')->assertSee('Recent');
    }
}
