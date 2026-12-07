<?php

namespace Tests\Feature;

use App\Models\CeeJawaban;
use App\Models\CeePertanyaan;
use App\Models\CeeUnsur;
use App\Models\Opd;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Activitylog\Models\Activity;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/** Kuesioner CEE 1a: pengisian anonim dan simpan ulang setelah dihapus. */
class CeeKuesionerAnonimTest extends TestCase
{
    use RefreshDatabase;

    /** @return array{User, array<string, mixed>} */
    private function siapkan(string $peran): array
    {
        Role::findOrCreate($peran, 'web');
        $user = User::factory()->create(['opd_id' => null]);
        $user->assignRole($peran);
        $opd = Opd::create(['nama' => 'DINAS UJI']);
        $unsur = CeeUnsur::firstOrCreate(['kode' => 'Z'], ['nama' => 'Unsur Uji', 'urutan' => 99]);
        $tanya = CeePertanyaan::create(['cee_unsur_id' => $unsur->id, 'pertanyaan' => 'Uji?', 'urutan' => 1]);

        return [$user, ['opd_id' => $opd->id, 'tahun' => 2026, 'jawaban' => [$tanya->id => 3]]];
    }

    public function test_dua_pengisian_anonim_tersimpan_terpisah_tanpa_jejak_akun(): void
    {
        [$user, $isian] = $this->siapkan('cee-survey');
        $isian += ['anonim' => true, 'responden_nama' => 'Nama Asli', 'responden_jabatan' => 'Jabatan Asli'];

        $this->actingAs($user)->post('/cee/1a', $isian)->assertSessionHasNoErrors();
        $this->actingAs($user)->post('/cee/1a', $isian)->assertSessionHasNoErrors();

        $baris = CeeJawaban::all();
        $this->assertCount(2, $baris->pluck('responden_nama')->unique());
        foreach ($baris as $b) {
            $this->assertStringStartsWith('Anonim ', $b->responden_nama);
            $this->assertSame('Anonim', $b->responden_jabatan);
            $this->assertNull($b->submitted_by);
        }
        $catatan = Activity::where('subject_type', CeeJawaban::class)->get();
        $this->assertCount(2, $catatan);
        $this->assertSame([null], $catatan->pluck('causer_id')->unique()->all());
    }

    public function test_tanpa_anonim_identitas_tetap_wajib(): void
    {
        [$user, $isian] = $this->siapkan('cee-survey');

        $this->actingAs($user)->post('/cee/1a', $isian + ['anonim' => false])
            ->assertSessionHasErrors(['responden_nama', 'responden_jabatan']);
    }

    public function test_nama_yang_pernah_dihapus_bisa_mengisi_lagi(): void
    {
        [$user, $isian] = $this->siapkan('admin');
        $isian += ['responden_nama' => 'Budi', 'responden_jabatan' => 'Staf'];

        $this->actingAs($user)->post('/cee/1a', $isian);
        CeeJawaban::query()->delete();
        $this->actingAs($user)->post('/cee/1a', $isian)->assertRedirect();

        $this->assertSame(1, CeeJawaban::count());
    }
}
