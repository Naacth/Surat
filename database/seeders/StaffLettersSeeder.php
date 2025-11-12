<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Letter;
use App\Models\Disposition;
use App\Models\User;
use Carbon\Carbon;

class StaffLettersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil semua staff
        $staffs = User::where('role', 'staff')->where('is_active', true)->get();
        
        if ($staffs->isEmpty()) {
            $this->command->warn('Tidak ada staff yang ditemukan. Pastikan DivisionStaffSeeder sudah dijalankan.');
            return;
        }

        $this->command->info('Memulai pembuatan surat untuk ' . $staffs->count() . ' staff...');

        $letterCounter = 1;
        $dispositionCounter = 1;

        foreach ($staffs as $staff) {
            $division = $staff->division;
            $year = date('Y');
            $month = date('m');

            // 5 Surat Masuk per staff
            $incomingLetters = [];
            for ($i = 1; $i <= 5; $i++) {
                $letterNumber = 'SM/' . $year . '/' . $month . '/' . str_pad($letterCounter, 4, '0', STR_PAD_LEFT);
                
                $letter = Letter::create([
                    'letter_number' => $letterNumber,
                    'letter_type' => 'incoming',
                    'subject' => 'Surat Masuk ' . $division . ' - ' . $i . ' - ' . $staff->name,
                    'content' => 'Isi surat masuk dari ' . $division . ' untuk staff ' . $staff->name . '. Surat ini berisi informasi penting yang perlu ditindaklanjuti.',
                    'sender' => 'Pengirim Eksternal ' . $i,
                    'date_received' => Carbon::now()->subDays(rand(1, 60)),
                    'status' => ['draft', 'pending', 'approved', 'completed'][rand(0, 3)],
                    'priority' => ['low', 'medium', 'high', 'urgent'][rand(0, 3)],
                    'created_by' => $staff->id,
                    'assigned_to' => $staff->id,
                    'division' => $division,
                    'company_id' => $staff->company_id ?? null,
                ]);

                $incomingLetters[] = $letter;
                $letterCounter++;
            }

            // 5 Surat Keluar per staff
            $outgoingLetters = [];
            for ($i = 1; $i <= 5; $i++) {
                $letterNumber = 'SK/' . $year . '/' . $month . '/' . str_pad($letterCounter, 4, '0', STR_PAD_LEFT);
                
                $letter = Letter::create([
                    'letter_number' => $letterNumber,
                    'letter_type' => 'outgoing',
                    'subject' => 'Surat Keluar ' . $division . ' - ' . $i . ' - ' . $staff->name,
                    'content' => 'Isi surat keluar dari ' . $division . ' oleh staff ' . $staff->name . '. Surat ini dikirim untuk keperluan komunikasi eksternal.',
                    'recipient' => 'Penerima Eksternal ' . $i,
                    'date_sent' => Carbon::now()->subDays(rand(1, 60)),
                    'status' => ['draft', 'pending', 'approved', 'completed'][rand(0, 3)],
                    'priority' => ['low', 'medium', 'high', 'urgent'][rand(0, 3)],
                    'created_by' => $staff->id,
                    'assigned_to' => $staff->id,
                    'division' => $division,
                    'company_id' => $staff->company_id ?? null,
                ]);

                $outgoingLetters[] = $letter;
                $letterCounter++;
            }

            // Gabungkan semua surat untuk disposisi
            $allLetters = array_merge($incomingLetters, $outgoingLetters);

            // 5 Disposisi per staff (dari surat yang sudah dibuat)
            for ($i = 1; $i <= 5; $i++) {
                $letter = $allLetters[array_rand($allLetters)];

                // Pilih user tujuan untuk disposisi
                $otherStaffs = User::where('role', 'staff')
                    ->where('division', $division)
                    ->where('id', '!=', $staff->id)
                    ->get();
                
                $pimpinans = User::where('role', 'pimpinan')->where('is_active', true)->get();
                
                $toUser = null;
                if ($otherStaffs->isNotEmpty() && rand(0, 1)) {
                    $toUser = $otherStaffs->random();
                } elseif ($pimpinans->isNotEmpty()) {
                    $toUser = $pimpinans->random();
                } else {
                    $toUser = $staff; // Fallback ke staff sendiri jika tidak ada pilihan lain
                }

                Disposition::create([
                    'letter_id' => $letter->id,
                    'from_user_id' => $staff->id,
                    'to_user_id' => $toUser->id,
                    'note' => 'Disposisi dari ' . $staff->name . ' (' . $division . ') untuk surat: ' . $letter->subject,
                    'status' => ['pending', 'in_progress', 'completed'][rand(0, 2)],
                    'priority' => ['low', 'medium', 'high', 'urgent'][rand(0, 3)],
                    'due_date' => Carbon::now()->addDays(rand(1, 30)),
                    'completed_at' => rand(0, 1) ? Carbon::now()->subDays(rand(1, 10)) : null,
                ]);

                $dispositionCounter++;
            }
        }

        $totalLetters = Letter::count();
        $totalDispositions = Disposition::count();

        $this->command->info('Berhasil membuat surat dan disposisi untuk semua staff!');
        $this->command->info('Total Surat: ' . $totalLetters);
        $this->command->info('Total Disposisi: ' . $totalDispositions);
    }
}

