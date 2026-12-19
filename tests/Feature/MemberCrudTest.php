<?php

namespace Tests\Feature;

use App\Models\Member;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MemberCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_view_members_index_and_api(): void
    {
        Member::create([
            'member_code' => 'MBR-0001',
            'name' => 'Rina Susanti',
            'phone' => '08123456789',
            'email' => 'rina@example.com',
        ]);

        $this->get('/members')->assertStatus(200)->assertSee('Member');
        $this->getJson(route('members.api'))
            ->assertStatus(200)
            ->assertJsonFragment(['member_code' => 'MBR-0001', 'name' => 'Rina Susanti']);
    }

    public function test_can_create_member_with_auto_generated_code(): void
    {
        $this->post(route('members.store'), [
            'name' => 'Andi Pratama',
            'phone' => '0811111111',
            'email' => 'andi@example.com',
            'address' => 'Jakarta',
        ])->assertRedirect(route('members.index'));

        $this->assertDatabaseHas('members', [
            'member_code' => 'MBR-0001',
            'name' => 'Andi Pratama',
        ]);

        $this->post(route('members.store'), [
            'name' => 'Budi Santoso',
        ])->assertRedirect(route('members.index'));

        $this->assertDatabaseHas('members', [
            'member_code' => 'MBR-0002',
            'name' => 'Budi Santoso',
        ]);
    }

    public function test_store_validation_fails_for_empty_name_or_duplicate_email(): void
    {
        Member::create(['member_code' => 'MBR-0001', 'name' => 'A', 'email' => 'dup@example.com']);

        $this->post(route('members.store'), ['name' => ''])
            ->assertSessionHasErrors('name');

        $this->post(route('members.store'), ['name' => 'B', 'email' => 'dup@example.com'])
            ->assertSessionHasErrors('email');
    }

    public function test_update_does_not_change_member_code(): void
    {
        $member = Member::create([
            'member_code' => 'MBR-0001',
            'name' => 'Nama Awal',
            'email' => 'awal@example.com',
        ]);

        $this->get(route('members.edit', $member->id))
            ->assertStatus(200)
            ->assertSee('MBR-0001');

        $this->put(route('members.update', $member->id), [
            'member_code' => 'MBR-9999', // harus diabaikan
            'name' => 'Nama Baru',
            'email' => 'awal@example.com', // email sendiri boleh tetap
        ])->assertRedirect(route('members.index'));

        $this->assertDatabaseHas('members', [
            'id' => $member->id,
            'member_code' => 'MBR-0001',
            'name' => 'Nama Baru',
        ]);
    }

    public function test_can_delete_member(): void
    {
        $member = Member::create(['member_code' => 'MBR-0001', 'name' => 'Hapus Saya']);

        $this->deleteJson(route('members.destroy', $member->id))
            ->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertDatabaseMissing('members', ['id' => $member->id]);
    }
}
