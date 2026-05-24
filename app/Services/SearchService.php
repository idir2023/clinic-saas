<?php
namespace App\Services;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Invoice;
use App\Models\Patient;

class SearchService
{
    public function globalSearch(string $query, array $filters = []): array
    {
        $results = [];

        if (!isset($filters['types']) || in_array('patients', $filters['types'])) {
            $results['patients'] = $this->searchPatients($query, $filters);
        }

        if (!isset($filters['types']) || in_array('doctors', $filters['types'])) {
            $results['doctors'] = $this->searchDoctors($query, $filters);
        }

        if (!isset($filters['types']) || in_array('appointments', $filters['types'])) {
            $results['appointments'] = $this->searchAppointments($query, $filters);
        }

        if (!isset($filters['types']) || in_array('invoices', $filters['types'])) {
            $results['invoices'] = $this->searchInvoices($query, $filters);
        }

        return $results;
    }

    public function searchPatients(string $query, array $filters = []): array
    {
        $q = Patient::with('user')
            ->where(function ($qb) use ($query) {
                $qb->where('first_name', 'like', "%{$query}%")
                    ->orWhere('last_name', 'like', "%{$query}%")
                    ->orWhere('email', 'like', "%{$query}%")
                    ->orWhere('phone', 'like', "%{$query}%")
                    ->orWhereRaw("first_name || ' ' || last_name like ?", ["%{$query}%"]);
            });

        if (isset($filters['gender'])) {
            $q->where('gender', $filters['gender']);
        }

        if (isset($filters['blood_group'])) {
            $q->where('blood_group', $filters['blood_group']);
        }

        return $q->limit($filters['limit'] ?? 10)->get()->toArray();
    }

    public function searchDoctors(string $query, array $filters = []): array
    {
        $q = Doctor::with('user')
            ->where(function ($qb) use ($query) {
                $qb->where('specialty', 'like', "%{$query}%")
                    ->orWhereHas('user', function ($u) use ($query) {
                        $u->where('name', 'like', "%{$query}%")
                            ->orWhere('email', 'like', "%{$query}%");
                    });
            });

        if (isset($filters['specialty'])) {
            $q->where('specialty', $filters['specialty']);
        }

        if (isset($filters['is_active'])) {
            $q->where('is_active', $filters['is_active']);
        }

        return $q->limit($filters['limit'] ?? 10)->get()->toArray();
    }

    public function searchAppointments(string $query, array $filters = []): array
    {
        $q = Appointment::with(['patient', 'doctor.user'])
            ->where(function ($qb) use ($query) {
                $qb->where('type', 'like', "%{$query}%")
                    ->orWhere('notes', 'like', "%{$query}%")
                    ->orWhereHas('patient', function ($p) use ($query) {
                        $p->where('first_name', 'like', "%{$query}%")
                            ->orWhere('last_name', 'like', "%{$query}%");
                    })
                    ->orWhereHas('doctor.user', function ($u) use ($query) {
                        $u->where('name', 'like', "%{$query}%");
                    });
            });

        if (isset($filters['status'])) {
            $q->whereIn('status', (array) $filters['status']);
        }

        if (isset($filters['date_from'])) {
            $q->where('appointment_date', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $q->where('appointment_date', '<=', $filters['date_to']);
        }

        if (isset($filters['doctor_id'])) {
            $q->where('doctor_id', $filters['doctor_id']);
        }

        if (isset($filters['patient_id'])) {
            $q->where('patient_id', $filters['patient_id']);
        }

        return $q->orderBy('appointment_date', 'desc')
            ->limit($filters['limit'] ?? 10)
            ->get()
            ->toArray();
    }

    public function searchInvoices(string $query, array $filters = []): array
    {
        $q = Invoice::with('patient')
            ->where(function ($qb) use ($query) {
                $qb->where('invoice_number', 'like', "%{$query}%")
                    ->orWhereHas('patient', function ($p) use ($query) {
                        $p->where('first_name', 'like', "%{$query}%")
                            ->orWhere('last_name', 'like', "%{$query}%");
                    });
            });

        if (isset($filters['status'])) {
            $q->whereIn('status', (array) $filters['status']);
        }

        return $q->orderBy('created_at', 'desc')
            ->limit($filters['limit'] ?? 10)
            ->get()
            ->toArray();
    }
}
