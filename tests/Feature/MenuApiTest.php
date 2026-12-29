<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class MenuApiTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $role = 'pengguna'): User
    {
        return User::create([
            'name' => ucfirst($role).' User',
            'email' => $role.'_'.uniqid().'@example.com',
            'password' => 'password123',
            'role' => $role,
        ]);
    }

    public function test_guest_can_view_menu_list_and_detail(): void
    {
        $category = Category::create(['nama_kategori' => 'Makanan']);
        $menu = Menu::create([
            'category_id' => $category->id,
            'name' => 'Nasi Goreng Spesial',
            'description' => 'Nasi goreng dengan telur dan ayam',
            'price' => 25000,
            'is_available' => true,
        ]);

        $listResponse = $this->getJson('/api/menus');
        $listResponse->assertStatus(200)
            ->assertJsonFragment([
                'id' => $menu->id,
                'name' => 'Nasi Goreng Spesial',
                'price' => 25000,
                'is_available' => true,
            ]);

        $detailResponse = $this->getJson("/api/menus/{$menu->id}");
        $detailResponse->assertStatus(200)
            ->assertJsonPath('data.id', $menu->id)
            ->assertJsonPath('data.category.nama_kategori', 'Makanan');
    }

    public function test_menu_list_supports_search_and_filters(): void
    {
        $makanan = Category::create(['nama_kategori' => 'Makanan']);
        $minuman = Category::create(['nama_kategori' => 'Minuman']);

        Menu::create([
            'category_id' => $makanan->id,
            'name' => 'Sate Ayam',
            'description' => 'Sate ayam bumbu kacang',
            'price' => 30000,
            'is_available' => true,
        ]);

        Menu::create([
            'category_id' => $minuman->id,
            'name' => 'Es Teh Manis',
            'description' => 'Minuman segar',
            'price' => 8000,
            'is_available' => false,
        ]);

        $this->getJson('/api/menus?q=Sate')
            ->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Sate Ayam');

        $this->getJson("/api/menus?category_id={$minuman->id}")
            ->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Es Teh Manis');

        $this->getJson('/api/menus?is_available=true')
            ->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Sate Ayam');
    }

    public function test_guest_cannot_manage_menus(): void
    {
        $category = Category::create(['nama_kategori' => 'Makanan']);
        $menu = Menu::create([
            'category_id' => $category->id,
            'name' => 'Bakso',
            'price' => 20000,
            'is_available' => true,
        ]);

        $this->postJson('/api/menus', [
            'category_id' => $category->id,
            'name' => 'Mie Ayam',
            'price' => 18000,
        ])->assertStatus(401);

        $this->putJson("/api/menus/{$menu->id}", [
            'category_id' => $category->id,
            'name' => 'Bakso Urat',
            'price' => 22000,
        ])->assertStatus(401);

        $this->deleteJson("/api/menus/{$menu->id}")
            ->assertStatus(401);
    }

    public function test_non_admin_cannot_manage_menus(): void
    {
        $user = $this->createUser('pengguna');
        Sanctum::actingAs($user);

        $category = Category::create(['nama_kategori' => 'Makanan']);
        $menu = Menu::create([
            'category_id' => $category->id,
            'name' => 'Bakso',
            'price' => 20000,
            'is_available' => true,
        ]);

        $this->postJson('/api/menus', [
            'category_id' => $category->id,
            'name' => 'Mie Ayam',
            'price' => 18000,
        ])->assertStatus(403);

        $this->patchJson("/api/menus/{$menu->id}", [
            'name' => 'Bakso Urat',
        ])->assertStatus(403);

        $this->deleteJson("/api/menus/{$menu->id}")
            ->assertStatus(403);
    }

    public function test_admin_can_create_update_and_delete_menu_with_image(): void
    {
        Storage::fake('public');

        $admin = $this->createUser('admin');
        Sanctum::actingAs($admin);

        $category = Category::create(['nama_kategori' => 'Makanan']);

        $createResponse = $this->postJson('/api/menus', [
            'category_id' => $category->id,
            'name' => 'Ayam Bakar',
            'description' => 'Ayam bakar madu',
            'price' => 35000,
            'is_available' => true,
            'image' => UploadedFile::fake()->image('ayam.jpg'),
        ]);

        $createResponse->assertStatus(201)
            ->assertJsonPath('data.name', 'Ayam Bakar');

        $menuId = $createResponse->json('data.id');
        $oldImage = $createResponse->json('data.image');
        $this->assertNotNull($oldImage);
        Storage::disk('public')->assertExists($oldImage);

        $updateResponse = $this->patchJson("/api/menus/{$menuId}", [
            'name' => 'Ayam Bakar Spesial',
            'price' => 40000,
            'image' => UploadedFile::fake()->image('ayam-baru.webp'),
        ]);

        $updateResponse->assertStatus(200)
            ->assertJsonPath('data.name', 'Ayam Bakar Spesial')
            ->assertJsonPath('data.price', 40000);

        $newImage = $updateResponse->json('data.image');
        $this->assertNotSame($oldImage, $newImage);
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($newImage);

        $this->deleteJson("/api/menus/{$menuId}")
            ->assertStatus(200);

        Storage::disk('public')->assertMissing($newImage);
        $this->assertDatabaseMissing('menus', ['id' => $menuId]);
    }

    public function test_invalid_menu_data_returns_422(): void
    {
        $admin = $this->createUser('admin');
        Sanctum::actingAs($admin);

        $this->postJson('/api/menus', [
            'category_id' => 9999,
            'name' => '',
            'price' => -1000,
            'image' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['category_id', 'name', 'price', 'image']);
    }

    public function test_menu_shows_average_rating_and_reviews_count_and_cascades_on_delete(): void
    {
        $admin = $this->createUser('admin');
        $reviewer1 = $this->createUser('pengguna');
        $reviewer2 = $this->createUser('pengguna');

        $category = Category::create(['nama_kategori' => 'Minuman']);
        $menu = Menu::create([
            'category_id' => $category->id,
            'name' => 'Kopi Susu',
            'price' => 22000,
            'is_available' => true,
        ]);

        Review::create([
            'user_id' => $reviewer1->id,
            'menu_id' => $menu->id,
            'rating' => 5,
            'taste_rating' => 5,
            'presentation_rating' => 5,
            'comment' => 'Enak sekali',
        ]);

        Review::create([
            'user_id' => $reviewer2->id,
            'menu_id' => $menu->id,
            'rating' => 4,
            'taste_rating' => 4,
            'presentation_rating' => 4,
            'comment' => 'Mantap',
        ]);

        $this->getJson("/api/menus/{$menu->id}")
            ->assertStatus(200)
            ->assertJsonPath('data.average_rating', 4.5)
            ->assertJsonPath('data.reviews_count', 2);

        Sanctum::actingAs($admin);
        $this->deleteJson("/api/menus/{$menu->id}")
            ->assertStatus(200);

        $this->assertDatabaseMissing('menus', ['id' => $menu->id]);
        $this->assertDatabaseCount('reviews', 0);
    }
}
