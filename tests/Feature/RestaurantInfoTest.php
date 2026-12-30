<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Menu;
use App\Models\RestaurantInfo;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RestaurantInfoTest extends TestCase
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

    public function test_guest_cannot_access_restaurant_info_edit(): void
    {
        $this->get(route('admin.restaurant-info.edit'))
            ->assertRedirect(route('admin.login'));

        $this->put(route('admin.restaurant-info.update'), [
            'name' => 'DineScope',
            'address' => 'Jl. Braga',
        ])->assertRedirect(route('admin.login'));
    }

    public function test_non_admin_cannot_access_or_update_restaurant_info(): void
    {
        $user = $this->createUser('pengguna');

        $this->actingAs($user)
            ->get(route('admin.restaurant-info.edit'))
            ->assertRedirect(route('admin.login'));

        $this->actingAs($user)
            ->put(route('admin.restaurant-info.update'), [
                'name' => 'DineScope',
                'address' => 'Jl. Braga',
            ])->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_open_edit_page(): void
    {
        $admin = $this->createUser('admin');
        RestaurantInfo::create([
            'name' => 'DineScope',
            'address' => 'Jl. Tamblong No. 3, Bandung',
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.restaurant-info.edit'))
            ->assertStatus(200)
            ->assertSee('Informasi Restoran')
            ->assertSee('DineScope');
    }

    public function test_admin_can_update_restaurant_info_and_manage_images(): void
    {
        Storage::fake('public');

        $admin = $this->createUser('admin');
        $info = RestaurantInfo::create([
            'name' => 'DineScope Lama',
            'address' => 'Alamat Lama',
            'is_active' => true,
        ]);

        // Upload awal foto interior & eksterior
        $this->actingAs($admin)
            ->put(route('admin.restaurant-info.update'), [
                'name' => 'DineScope Braga',
                'description' => 'Restoran modern di Bandung',
                'address' => 'Jl. Tamblong No. 3, Braga, Bandung',
                'phone' => '08123456789',
                'email' => 'info@dinescope.test',
                'opening_hours' => '10.00–22.00',
                'weekend_hours' => '10.00–23.59',
                'facilities' => ['Wi-Fi', 'Parking', 'AC'],
                'is_active' => true,
                'interior_image' => UploadedFile::fake()->image('interior1.jpg'),
                'exterior_image' => UploadedFile::fake()->image('exterior1.png'),
            ])
            ->assertRedirect(route('admin.restaurant-info.edit'))
            ->assertSessionHas('success');

        $info->refresh();
        $this->assertSame('DineScope Braga', $info->name);
        $this->assertSame(['Wi-Fi', 'Parking', 'AC'], $info->facilities);
        $this->assertTrue($info->is_active);
        $oldInterior = $info->interior_image;
        $oldExterior = $info->exterior_image;
        Storage::disk('public')->assertExists($oldInterior);
        Storage::disk('public')->assertExists($oldExterior);

        // Update tanpa foto pengganti -> foto lama tetap ada
        $this->actingAs($admin)
            ->put(route('admin.restaurant-info.update'), [
                'name' => 'DineScope Braga Updated',
                'address' => 'Jl. Tamblong No. 3, Braga, Bandung',
                'is_active' => false,
            ])
            ->assertRedirect(route('admin.restaurant-info.edit'));

        $info->refresh();
        $this->assertSame('DineScope Braga Updated', $info->name);
        $this->assertFalse($info->is_active);
        $this->assertSame($oldInterior, $info->interior_image);
        $this->assertSame($oldExterior, $info->exterior_image);
        Storage::disk('public')->assertExists($oldInterior);
        Storage::disk('public')->assertExists($oldExterior);

        // Ganti foto interior -> foto lama terhapus, foto baru tersimpan
        $this->actingAs($admin)
            ->put(route('admin.restaurant-info.update'), [
                'name' => 'DineScope Braga Updated',
                'address' => 'Jl. Tamblong No. 3, Braga, Bandung',
                'interior_image' => UploadedFile::fake()->image('interior2.webp'),
            ])
            ->assertRedirect(route('admin.restaurant-info.edit'));

        $info->refresh();
        $this->assertNotSame($oldInterior, $info->interior_image);
        Storage::disk('public')->assertMissing($oldInterior);
        Storage::disk('public')->assertExists($info->interior_image);
        Storage::disk('public')->assertExists($oldExterior);
    }

    public function test_invalid_restaurant_info_data_fails_validation(): void
    {
        $admin = $this->createUser('admin');

        $this->actingAs($admin)
            ->put(route('admin.restaurant-info.update'), [
                'name' => '',
                'address' => '',
                'email' => 'bukan-email',
                'interior_image' => UploadedFile::fake()->create('file.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHasErrors(['name', 'address', 'email', 'interior_image']);
    }

    public function test_public_catalog_displays_dynamic_restaurant_info_and_review_rating(): void
    {
        Storage::fake('public');

        $exteriorPath = UploadedFile::fake()->image('eksterior.jpg')->store('restaurant', 'public');
        RestaurantInfo::create([
            'name' => 'DineScope Dinamis',
            'description' => 'Deskripsi restoran dari database',
            'address' => 'Jl. Asia Afrika No. 10, Bandung',
            'phone' => '08111222333',
            'email' => 'halo@dinescope.test',
            'opening_hours' => '09.00–21.00',
            'weekend_hours' => '09.00–23.00',
            'facilities' => ['Wi-Fi', 'Musala'],
            'exterior_image' => $exteriorPath,
            'is_active' => true,
        ]);

        $category = Category::create(['nama_kategori' => 'Makanan']);
        $menu = Menu::create([
            'category_id' => $category->id,
            'name' => 'Nasi Goreng',
            'price' => 25000,
            'is_available' => true,
        ]);
        $user = $this->createUser('pengguna');
        Review::create([
            'user_id' => $user->id,
            'menu_id' => $menu->id,
            'rating' => 5,
            'taste_rating' => 5,
            'presentation_rating' => 5,
            'comment' => 'Sangat enak',
        ]);

        $this->get(route('menus.index'))
            ->assertStatus(200)
            ->assertSee('DINESCOPE DINAMIS')
            ->assertSee('Deskripsi restoran dari database')
            ->assertSee('Jl. Asia Afrika No. 10, Bandung')
            ->assertSee('08111222333')
            ->assertSee('halo@dinescope.test')
            ->assertSee('09.00–21.00')
            ->assertSee('09.00–23.00')
            ->assertSee('Musala')
            ->assertSee(Storage::disk('public')->url($exteriorPath))
            ->assertSee('5,0/5,0')
            ->assertSee('(1 ulasan)');
    }

    public function test_public_catalog_works_when_restaurant_info_is_null(): void
    {
        $this->assertDatabaseCount('restaurant_infos', 0);

        $this->get(route('menus.index'))
            ->assertStatus(200)
            ->assertSee('DINESCOPE')
            ->assertSee('Jl. Tamblong No. 3, Braga, Kota Bandung, Jawa Barat')
            ->assertSee('Wi-Fi');
    }
}
