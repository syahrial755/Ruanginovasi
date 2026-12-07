<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Idea;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use RuntimeException;
use Tests\TestCase;

class RuangInovasiTest extends TestCase
{
    use RefreshDatabase;

    // Pengaman: tes tidak boleh mengosongkan database MySQL
    protected function beforeRefreshingDatabase()
    {
        if (config('database.default') !== 'sqlite') {
            throw new RuntimeException('Tes dihentikan: jalankan dengan database sqlite (lihat phpunit.xml).');
        }
    }

    private function user(string $nama, string $role = 'member', bool $aktif = true): User
    {
        $user = new User([
            'nama' => $nama, 'username' => $nama,
            'email' => "{$nama}@contoh.test", 'password' => 'rahasia123',
        ]);
        $user->role = $role;
        $user->is_active = $aktif;
        $user->save();

        return $user;
    }

    private function kategori(): Category
    {
        $kategori = new Category(['nama_kategori' => 'Teknologi']);
        $kategori->slug = 'teknologi';
        $kategori->save();

        return $kategori;
    }

    private function dataIde(Category $kategori, array $ubah = []): array
    {
        return $ubah + [
            'judul' => 'Kebun Pintar',
            'deskripsi' => 'Penyiraman otomatis.',
            'id_kategori' => $kategori->id_kategori,
            'tags' => 'iot, IoT, kebun',
        ];
    }

    private function unggah(User $pemilik, Category $kategori): Idea
    {
        $this->actingAs($pemilik)->post('/ideas', $this->dataIde($kategori))->assertSessionHasNoErrors();

        return Idea::firstOrFail();
    }

    public function test_registrasi_login_dan_logout(): void
    {
        $this->post('/registrasi', [
            'nama' => 'Budi', 'username' => 'budi', 'email' => 'budi@contoh.test',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('member.dashboard'));
        $this->assertDatabaseHas('users', ['email' => 'budi@contoh.test', 'role' => 'member']);

        $this->post('/logout')->assertRedirect(route('beranda'));
        $this->assertGuest();

        $this->post('/login', ['email' => 'budi@contoh.test', 'password' => 'salah'])->assertSessionHas('gagal');
        $this->assertGuest();

        $this->post('/login', ['email' => 'budi@contoh.test', 'password' => 'rahasia123']);
        $this->assertAuthenticated();
    }

    public function test_validasi_registrasi_dan_ide(): void
    {
        $this->post('/registrasi', [])->assertSessionHasErrors(['nama', 'username', 'email', 'password']);

        $this->actingAs($this->user('ani'))
            ->post('/ideas', ['gambar' => UploadedFile::fake()->create('berkas.pdf', 10)])
            ->assertSessionHasErrors(['judul', 'deskripsi', 'id_kategori', 'gambar']);
        $this->assertDatabaseCount('ideas', 0);
    }

    public function test_hak_akses(): void
    {
        $this->get('/dasbor')->assertRedirect(route('login'));
        $this->get('/admin')->assertRedirect(route('login'));

        $this->actingAs($this->user('ani'))->get('/admin')->assertForbidden();
        $this->actingAs($this->user('bos', 'admin'))->get('/unggah-ide')->assertForbidden();
        $this->actingAs($this->user('cici', 'member', false))->get('/dasbor')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_crud_ide_relasi_dan_notifikasi(): void
    {
        $admin = $this->user('bos', 'admin');
        $pemilik = $this->user('ani');
        $kategori = $this->kategori();
        $idea = $this->unggah($pemilik, $kategori);

        $this->assertSame('pending', $idea->status);
        $this->assertCount(2, $idea->tags);
        $this->assertDatabaseHas('notifications', ['id_user' => $admin->id_user, 'id_referensi' => $idea->id_ide]);
        $this->get('/dasbor')->assertOk()->assertSee('Kebun Pintar');
        $this->get("/ideas/{$idea->slug}")->assertOk();
        $this->get("/ideas/{$idea->slug}/edit")->assertOk();

        $idea->status = 'published';
        $idea->save();
        $this->put("/ideas/{$idea->slug}", $this->dataIde($kategori, ['judul' => 'Kebun Cerdas']));
        $this->assertDatabaseHas('ideas', ['judul' => 'Kebun Cerdas', 'status' => 'pending']);

        $this->delete("/ideas/{$idea->slug}")->assertRedirect(route('member.dashboard'));
        $this->assertDatabaseCount('ideas', 0);
        $this->assertDatabaseCount('idea_tags', 0);
    }

    public function test_ide_orang_lain_terlindungi(): void
    {
        $idea = $this->unggah($this->user('ani'), $this->kategori());
        $this->actingAs($this->user('dodi'));

        $this->get("/ideas/{$idea->slug}")->assertForbidden();
        $this->put("/ideas/{$idea->slug}", [])->assertForbidden();
        $this->delete("/ideas/{$idea->slug}")->assertForbidden();
    }

    public function test_beranda_dan_jumlah_view(): void
    {
        $idea = $this->unggah($this->user('ani'), $this->kategori());
        $this->post('/logout');

        $this->get('/')->assertOk()->assertDontSee('Kebun Pintar');

        $idea->status = 'published';
        $idea->save();

        $this->get('/?q=iot&kategori=teknologi')->assertOk()->assertSee('Kebun Pintar');
        $this->get("/ideas/{$idea->slug}")->assertOk();
        $this->assertSame(1, $idea->fresh()->jumlah_view);
    }

    public function test_crud_kategori(): void
    {
        $this->actingAs($this->user('bos', 'admin'));
        $this->get('/admin')->assertOk();

        $this->post('/admin/kategori', ['nama_kategori' => 'Seni'])->assertRedirect(route('admin.kategori.index'));
        $this->post('/admin/kategori', ['nama_kategori' => 'Seni'])->assertSessionHasErrors('nama_kategori');

        $kategori = Category::firstOrFail();
        $this->get('/admin/kategori')->assertOk()->assertSee('Seni');
        $this->get("/admin/kategori/{$kategori->id_kategori}/edit")->assertOk();
        $this->put("/admin/kategori/{$kategori->id_kategori}", ['nama_kategori' => 'Desain']);
        $this->assertDatabaseHas('categories', ['slug' => 'desain']);

        $this->delete("/admin/kategori/{$kategori->id_kategori}");
        $this->assertDatabaseCount('categories', 0);
    }

    public function test_kategori_terpakai_tidak_bisa_dihapus(): void
    {
        $kategori = $this->kategori();
        $this->unggah($this->user('ani'), $kategori);

        $this->actingAs($this->user('bos', 'admin'))
            ->delete("/admin/kategori/{$kategori->id_kategori}")
            ->assertSessionHas('gagal');
        $this->assertDatabaseCount('categories', 1);
    }
}
