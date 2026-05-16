<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\File;

class SipmagController extends Controller
{
    protected function dataFilePath(): string
    {
        $path = storage_path('app/sipmag-data.json');
        File::ensureDirectoryExists(dirname($path));
        return $path;
    }

    protected function loadData(): array
    {
        $path = $this->dataFilePath();

        if (!File::exists($path)) {
            $data = [
                'roles' => ['mahasiswa', 'dosen', 'admin', 'perusahaan'],
                'users' => [
                    ['id' => 1, 'name' => 'Ali Mahasiswa', 'role' => 'mahasiswa', 'email' => 'ali@student.umkt.ac.id'],
                    ['id' => 2, 'name' => 'Dewi Dosen', 'role' => 'dosen', 'email' => 'dewi@umkt.ac.id'],
                    ['id' => 3, 'name' => 'Admin Prodi', 'role' => 'admin', 'email' => 'admin@umkt.ac.id'],
                    ['id' => 4, 'name' => 'PT Mitra Karya', 'role' => 'perusahaan', 'email' => 'hr@mitra.com'],
                ],
                'companies' => [
                    ['id' => 1, 'name' => 'PT Mitra Karya', 'contact' => 'hr@mitra.com', 'sector' => 'Teknologi'],
                ],
                'internships' => [],
                'reports' => [],
            ];
            $this->saveData($data);
            return $data;
        }

        return json_decode(File::get($path), true) ?: [];
    }

    protected function saveData(array $data): bool
    {
        File::put($this->dataFilePath(), json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        return true;
    }

    protected function getRole(Request $request): string
    {
        $role = strtolower($request->input('role', 'mahasiswa'));
        if (!in_array($role, ['mahasiswa', 'dosen', 'admin', 'perusahaan'], true)) {
            throw new \InvalidArgumentException('Role tidak valid. Gunakan mahasiswa, dosen, admin, atau perusahaan.');
        }
        return $role;
    }

    public function index(): \Illuminate\View\View
    {
        return view('sipmag');
    }

    public function dashboard(Request $request): JsonResponse
    {
        $role = $this->getRole($request);
        $data = $this->loadData();

        switch ($role) {
            case 'mahasiswa':
                return response()->json([
                    'role' => 'Mahasiswa',
                    'summary' => 'Akses pengajuan magang, status aplikasi, dan laporan.',
                    'applications' => array_values(array_filter($data['internships'], fn($item) => $item['student_role'] === 'mahasiswa' && $item['student_id'] === (int) $request->input('user_id', 1))),
                    'available_companies' => $data['companies'],
                ]);
            case 'dosen':
                return response()->json([
                    'role' => 'Dosen Pembimbing',
                    'summary' => 'Akses daftar mahasiswa magang, penugasan dosen pembimbing, dan review laporan.',
                    'pending_assignments' => array_values(array_filter($data['internships'], fn($item) => $item['admin_status'] === 'disetujui' && empty($item['supervisor_id']))),
                    'reports' => array_values($data['reports']),
                ]);
            case 'admin':
                return response()->json([
                    'role' => 'Admin Program Studi',
                    'summary' => 'Akses manajemen data magang, perusahaan mitra, dan persetujuan akhir.',
                    'total_students' => count(array_filter($data['users'], fn($user) => $user['role'] === 'mahasiswa')),
                    'total_companies' => count($data['companies']),
                    'total_applications' => count($data['internships']),
                    'pending_applications' => count(array_filter($data['internships'], fn($item) => $item['admin_status'] === 'menunggu')),
                ]);
            case 'perusahaan':
                return response()->json([
                    'role' => 'Perusahaan Mitra',
                    'summary' => 'Akses permintaan magang dari mahasiswa dan status verifikasi perusahaan.',
                    'incoming_requests' => array_values(array_filter($data['internships'], fn($item) => $item['company_id'] === (int) $request->input('company_id', 1))),
                ]);
            default:
                return response()->json(['message' => 'Role tidak dikenali.'], 400);
        }
    }

    public function applyInternship(Request $request): JsonResponse
    {
        $role = $this->getRole($request);
        if ($role !== 'mahasiswa') {
            return response()->json(['message' => 'Hanya mahasiswa yang bisa mengajukan magang.'], 403);
        }

        $data = $this->loadData();
        $studentId = (int) $request->input('student_id', 1);
        $companyId = (int) $request->input('company_id', 1);
        $title = $request->input('title', 'Magang Industri');
        $description = $request->input('description', 'Pengajuan magang untuk mendukung kurikulum.');

        $application = [
            'id' => count($data['internships']) + 1,
            'student_id' => $studentId,
            'student_role' => 'mahasiswa',
            'company_id' => $companyId,
            'title' => $title,
            'description' => $description,
            'admin_status' => 'menunggu',
            'company_status' => 'menunggu',
            'supervisor_id' => null,
            'created_at' => now()->toDateTimeString(),
        ];

        $data['internships'][] = $application;
        $this->saveData($data);

        return response()->json(['message' => 'Pengajuan magang berhasil dibuat.', 'application' => $application]);
    }

    public function listApplications(Request $request): JsonResponse
    {
        $role = $this->getRole($request);
        $data = $this->loadData();
        $userId = (int) $request->input('user_id', 1);
        $companyId = (int) $request->input('company_id', 1);

        $applications = match ($role) {
            'mahasiswa' => array_values(array_filter($data['internships'], fn($item) => $item['student_id'] === $userId)),
            'dosen' => array_values(array_filter($data['internships'], fn($item) => !empty($item['supervisor_id']))),
            'admin' => $data['internships'],
            'perusahaan' => array_values(array_filter($data['internships'], fn($item) => $item['company_id'] === $companyId)),
            default => [],
        };

        return response()->json(['role' => $role, 'applications' => $applications]);
    }

    public function updateApplicationStatus(Request $request, int $id): JsonResponse
    {
        $role = $this->getRole($request);
        $data = $this->loadData();
        $status = $request->input('status', 'disetujui');

        foreach ($data['internships'] as &$application) {
            if ($application['id'] !== $id) {
                continue;
            }

            if ($role === 'admin') {
                $application['admin_status'] = $status;
                $message = 'Status aplikasi berhasil diperbarui oleh admin.';
            } elseif ($role === 'perusahaan') {
                $application['company_status'] = $status;
                $message = 'Status aplikasi berhasil diperbarui oleh perusahaan mitra.';
            } else {
                return response()->json(['message' => 'Hanya admin atau perusahaan yang bisa mengubah status aplikasi.'], 403);
            }

            $this->saveData($data);
            return response()->json(['message' => $message, 'application' => $application]);
        }

        return response()->json(['message' => 'Aplikasi magang tidak ditemukan.'], 404);
    }

    public function assignSupervisor(Request $request, int $id): JsonResponse
    {
        $role = $this->getRole($request);
        if (!in_array($role, ['admin', 'dosen'], true)) {
            return response()->json(['message' => 'Hanya admin atau dosen pembimbing yang bisa menugaskan dosen pembimbing.'], 403);
        }

        $supervisorId = (int) $request->input('supervisor_id', 2);
        $data = $this->loadData();

        foreach ($data['internships'] as &$application) {
            if ($application['id'] !== $id) {
                continue;
            }

            $application['supervisor_id'] = $supervisorId;
            $application['supervisor_assigned_at'] = now()->toDateTimeString();
            $this->saveData($data);

            return response()->json(['message' => 'Dosen pembimbing berhasil ditugaskan.', 'application' => $application]);
        }

        return response()->json(['message' => 'Aplikasi magang tidak ditemukan.'], 404);
    }

    public function submitReport(Request $request, int $id): JsonResponse
    {
        $role = $this->getRole($request);
        if ($role !== 'mahasiswa') {
            return response()->json(['message' => 'Hanya mahasiswa yang boleh mengirim laporan magang.'], 403);
        }

        $reportText = $request->input('report', 'Laporan magang belum diisi.');
        $studentId = (int) $request->input('student_id', 1);
        $data = $this->loadData();

        foreach ($data['internships'] as &$application) {
            if ($application['id'] !== $id || $application['student_id'] !== $studentId) {
                continue;
            }

            $report = [
                'id' => count($data['reports']) + 1,
                'application_id' => $id,
                'student_id' => $studentId,
                'report' => $reportText,
                'submitted_at' => now()->toDateTimeString(),
            ];

            $data['reports'][] = $report;
            $application['report_status'] = 'terkirim';
            $this->saveData($data);

            return response()->json(['message' => 'Laporan magang berhasil dikirim.', 'report' => $report]);
        }

        return response()->json(['message' => 'Aplikasi magang tidak ditemukan atau tidak sesuai mahasiswa.'], 404);
    }

    public function createCompany(Request $request): JsonResponse
    {
        $role = $this->getRole($request);
        if ($role !== 'admin') {
            return response()->json(['message' => 'Hanya admin program studi yang boleh menambah perusahaan mitra.'], 403);
        }

        $data = $this->loadData();
        $company = [
            'id' => count($data['companies']) + 1,
            'name' => $request->input('name', 'Perusahaan Baru'),
            'contact' => $request->input('contact', 'contact@example.com'),
            'sector' => $request->input('sector', 'Teknologi'),
        ];

        $data['companies'][] = $company;
        $this->saveData($data);

        return response()->json(['message' => 'Perusahaan mitra baru berhasil ditambahkan.', 'company' => $company]);
    }

    public function sampleData(Request $request): JsonResponse
    {
        $data = $this->loadData();
        return response()->json(['message' => 'Data SIPMAG awal berhasil dimuat.', 'data' => $data]);
    }
}
