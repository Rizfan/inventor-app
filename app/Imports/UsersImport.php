<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class UsersImport implements ToModel, WithHeadingRow, WithChunkReading, ShouldQueue
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        try {
            $user = User::create([
                'name' => $row['name'],
                'email' => $row['email'],
                'password' => $row['password'],
            ]);
            $user->assignRole($row['roles']);

            return $user;
        } catch (\Exception $e) {
            return Log::error('Error importing user: ' . $e->getMessage());
        }
    }


    public function chunkSize(): int
    {
        return 500;
    }
}
