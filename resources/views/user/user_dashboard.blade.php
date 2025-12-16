@extends('user.layouts.app')

@section('content')
<!-- Add this at the beginning of content section -->
<script>
    window.onload = function() {
        // Check if the user is a patient
        fetch('{{ route("user.api.check.patient") }}')
            .then(response => response.json())
            .then(data => {
                if (!data.isPatient) {
                    // Show the "Incomplete Profile" alert if the user is not a patient
                    Swal.fire({
                        title: 'Incomplete Profile',
                        text: 'Please fill in all required data about you to proceed smoothly.',
                        icon: 'warning',
                        confirmButtonColor: '#4361ee',
                        confirmButtonText: 'Go to Profile'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = '{{ route("user.profile") }}';
                        }
                    });
                }
            });
    }
</script>

@if(session('success'))
    <script>
        Swal.fire({
            title: 'Success!',
            text: '{{ session('success') }}',
            icon: 'success',
            confirmButtonColor: '#4361ee',
            confirmButtonText: 'OK'
        });
    </script>
@endif

<div class="dashboard-container">
    <!-- Welcome Section -->
    <div class="welcome-card">
        <div class="welcome-content">
            <div class="welcome-text">
                <h2 class="welcome-title">
                    <i class="fas fa-smile-beam welcome-icon"></i>
                    Welcome back, {{ Auth::user()->name }}
                </h2>
                <p class="welcome-description">Manage your dental appointments and health information all in one place.</p>
                <a href="{{ route('user.book.appointment') }}" class="btn-appointment">
                    <i class="fas fa-calendar-plus"></i> Schedule Appointment
                </a>
            </div>
            <div class="welcome-graphic">
                <i class="fas fa-teeth"></i>
            </div>
        </div>
    </div>

    <div class="dashboard-grid">
        <!-- Upcoming Appointments -->
        <div class="dashboard-card">
            <div class="card-header">
                <div class="header-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <h3 class="card-title">Upcoming Appointments</h3>
            </div>
            <div class="card-body">
                @if(!is_null($appointments) && count($appointments) > 0)
                    <div class="appointments-table">
                        <table>
                            <thead>
                                <tr>
                                    <th>Date & Time</th>
                                    <th>Status</th>
                                    <th class="text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($appointments as $appointment)
                                <tr>
                                    <td>
                                        <div class="appointment-date">
                                            <span class="date">{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('M d, Y') }}</span>
                                            <span class="day">{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('l') }}</span>
                                            <span class="time @if(!$appointment->appointment_time) text-gray-500 @else text-blue-600 font-semibold @endif">
                                                @if($appointment->appointment_time)
                                                    {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}
                                                @else
                                                    Time is pending...
                                                @endif
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="status-badge {{ $appointment->status }}">
                                            {{ ucfirst($appointment->status) }}
                                        </span>
                                    </td>
                                    <td class="text-right">
                                        <button type="button" onclick="showAppointmentDetails({{ json_encode($appointment) }})" class="btn-view">
                                            <i class="fas fa-eye"></i> Details
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="fas fa-calendar-times"></i>
                        </div>
                        <h4 class="empty-title">No Upcoming Appointments</h4>
                        <p class="empty-description">You don't have any scheduled appointments at the moment.</p>
                        <a href="{{ route('user.book.appointment') }}" class="btn-book">
                            <i class="fas fa-calendar-plus"></i> Book Now
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Appointment Details Modal -->
        <div id="appointmentDetailsModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-center justify-center min-h-screen px-4 text-center sm:block sm:p-0">
                <!-- Background overlay -->
                <div class="fixed inset-0 bg-gray-800 bg-opacity-75 transition-opacity" aria-hidden="true"></div>

                <!-- Modal panel -->
                <div class="inline-block align-bottom bg-white rounded-2xl shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <!-- Modal Header -->
                    <div class="bg-gradient-to-r from-sky-500 to-blue-600 px-6 py-4 rounded-t-2xl">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-white" id="modal-title">Appointment Details</h3>
                            <button type="button" onclick="closeAppointmentDetails()" class="text-white hover:text-gray-200 focus:outline-none">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Modal Body -->
                    <div class="px-6 py-4">
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-medium text-gray-500">Date</span>
                                <span id="modalAppointmentDate" class="text-sm font-semibold text-gray-900"></span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-medium text-gray-500">Time</span>
                                <span id="modalAppointmentTime" class="text-sm font-semibold text-gray-900"></span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-medium text-gray-500">Status</span>
                                <span id="modalAppointmentStatus" class="px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800"></span>
                            </div>
                            <div>
                                <span class="block text-sm font-medium text-gray-500 mb-1">Notes</span>
                                <p id="modalAppointmentNotes" class="text-sm text-gray-600 bg-gray-50 rounded-lg p-3 min-h-[60px]"></p>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Footer -->
                    <div class="bg-gray-50 px-6 py-4 rounded-b-2xl">
                        <button type="button" onclick="closeAppointmentDetails()" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-gradient-to-r from-sky-500 to-blue-600 text-base font-medium text-white hover:from-sky-600 hover:to-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-sky-500 sm:w-auto sm:text-sm">
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dental Health Tips -->
        <div class="dashboard-card">
            <div class="card-header">
                <div class="header-icon">
                    <i class="fas fa-tooth"></i>
                </div>
                <h3 class="card-title">Dental Health Tips</h3>
            </div>
            <div class="card-body">
                <ul class="health-tips">
                    <li class="tip-item">
                        <div class="tip-icon">
                            <i class="fas fa-brush"></i>
                        </div>
                        <div class="tip-content">
                            <h4 class="tip-title">Brush Twice Daily</h4>
                            <p class="tip-description">Brush your teeth for two minutes, twice a day with fluoride toothpaste.</p>
                        </div>
                    </li>
                    <li class="tip-item">
                        <div class="tip-icon">
                            <i class="fas fa-wind"></i>
                        </div>
                        <div class="tip-content">
                            <h4 class="tip-title">Floss Daily</h4>
                            <p class="tip-description">Clean between your teeth daily with floss or an interdental cleaner.</p>
                        </div>
                    </li>
                    <li class="tip-item">
                        <div class="tip-icon">
                            <i class="fas fa-user-md"></i>
                        </div>
                        <div class="tip-content">
                            <h4 class="tip-title">Regular Dental Visits</h4>
                            <p class="tip-description">Visit your dentist regularly for prevention and treatment of oral disease.</p>
                        </div>
                    </li>
                    <li class="tip-item">
                        <div class="tip-icon">
                            <i class="fas fa-apple-alt"></i>
                        </div>
                        <div class="tip-content">
                            <h4 class="tip-title">Healthy Diet</h4>
                            <p class="tip-description">Limit sugary snacks and drinks, and eat a balanced diet for good oral health.</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script>
    function showAppointmentDetails(appointment) {
        // Ensure the modal elements exist
        const modalDate = document.getElementById('modalAppointmentDate');
        const modalTime = document.getElementById('modalAppointmentTime');
        const modalStatus = document.getElementById('modalAppointmentStatus');
        const modalNotes = document.getElementById('modalAppointmentNotes');
        const modal = document.getElementById('appointmentDetailsModal');

        if (modalDate && modalTime && modalStatus && modalNotes && modal) {
            // Format the date using JavaScript
            const appointmentDate = new Date(appointment.appointment_date);
            const formattedDate = appointmentDate.toLocaleDateString('en-US', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });

            modalDate.textContent = formattedDate;
            modalTime.textContent = appointment.appointment_time || 'Time is pending...';
            modalStatus.textContent = appointment.status;
            modalNotes.textContent = appointment.notes || 'No notes available.';
            modal.classList.remove('hidden');
        } else {
            console.error('Modal elements not found.');
        }
    }

    function closeAppointmentDetails() {
        const modal = document.getElementById('appointmentDetailsModal');
        if (modal) {
            modal.classList.add('hidden');
        }
    }
</script>
@endpush

<style>
    /* Modern Dashboard Styles */
    :root {
        --primary: #4361ee;
        --primary-light: #4895ef;
        --secondary: #3f37c9;
        --accent: #4cc9f0;
        --success: #4CAF50;
        --warning: #ff9800;
        --danger: #f44336;
        --light: #f8f9fa;
        --dark: #212529;
        --gray: #6c757d;
        --gray-light: #e9ecef;
        --shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        --shadow-hover: 0 10px 15px rgba(0, 0, 0, 0.1);
        --gradient: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
        --gradient-accent: linear-gradient(135deg, var(--primary-light) 0%, var(--accent) 100%);
        --radius: 12px;
        --radius-sm: 8px;
        --transition: all 0.3s ease;
    }

    .dashboard-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 2rem 1rem;
    }

    /* Welcome Card */
    .welcome-card {
        background: var(--gradient);
        border-radius: var(--radius);
        overflow: hidden;
        margin-bottom: 2rem;
        box-shadow: var(--shadow);
        color: white;
    }

    .welcome-content {
        display: flex;
        align-items: center;
        padding: 2rem;
    }

    .welcome-text {
        flex: 1;
    }

    .welcome-title {
        font-size: 1.75rem;
        font-weight: 700;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
    }

    .welcome-icon {
        margin-right: 0.75rem;
        font-size: 1.5rem;
    }

    .welcome-description {
        font-size: 1rem;
        margin-bottom: 1.5rem;
        opacity: 0.9;
        max-width: 80%;
    }

    .btn-appointment {
        display: inline-flex;
        align-items: center;
        background-color: white;
        color: var(--primary);
        padding: 0.75rem 1.5rem;
        border-radius: 50px;
        font-weight: 600;
        text-decoration: none;
        transition: var(--transition);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .btn-appointment i {
        margin-right: 0.5rem;
    }

    .btn-appointment:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
    }

    .welcome-graphic {
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 5rem;
        opacity: 0.2;
    }

    /* Dashboard Grid */
    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }

    /* Dashboard Cards */
    .dashboard-card {
        background: white;
        border-radius: var(--radius);
        overflow: hidden;
        box-shadow: var(--shadow);
        transition: var(--transition);
        height: 100%;
    }

    .dashboard-card:hover {
        box-shadow: var(--shadow-hover);
    }

    .full-width {
        grid-column: 1 / -1;
    }

    .card-header {
        display: flex;
        align-items: center;
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid var(--gray-light);
    }

    .header-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: var(--gradient-accent);
        color: white;
        margin-right: 1rem;
        font-size: 1.25rem;
    }

    .card-title {
        font-size: 1.25rem;
        font-weight: 600;
        margin: 0;
        color: var(--dark);
    }

    .card-body {
        padding: 1.5rem;
    }

    /* Tables */
    .appointments-table, .history-table {
        width: 100%;
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    thead {
        background-color: var(--gray-light);
    }

    th {
        padding: 1rem;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--gray);
        text-align: left;
    }

    td {
        padding: 1rem;
        border-bottom: 1px solid var(--gray-light);
        vertical-align: middle;
    }

    tr:last-child td {
        border-bottom: none;
    }

    .appointment-date {
        display: flex;
        flex-direction: column;
    }

    .date {
        font-weight: 600;
        color: var(--dark);
    }

    .day {
        font-size: 0.85rem;
        color: var(--gray);
    }

    .treatment-badge {
        display: inline-block;
        padding: 0.4rem 0.8rem;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 500;
        background-color: rgba(67, 97, 238, 0.1);
        color: var(--primary);
    }

    .treatment-badge.empty {
        background-color: var(--gray-light);
        color: var(--gray);
    }

    .status-badge {
        display: inline-block;
        padding: 0.4rem 0.8rem;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 500;
        text-transform: capitalize;
    }

    .status-badge.pending {
        background-color: rgba(255, 152, 0, 0.1);
        color: var(--warning);
    }

    .status-badge.confirmed {
        background-color: rgba(76, 175, 80, 0.1);
        color: var(--success);
    }

    .status-badge.cancelled {
        background-color: rgba(244, 67, 54, 0.1);
        color: var(--danger);
    }

    .text-right {
        text-align: right;
    }

    .btn-view {
        display: inline-flex;
        align-items: center;
        padding: 0.5rem 1rem;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 500;
        text-decoration: none;
        color: var(--primary);
        border: 1px solid var(--primary);
        transition: var(--transition);
    }

    .btn-view i {
        margin-right: 0.4rem;
    }

    .btn-view:hover {
        background-color: var(--primary);
        color: white;
    }

    /* Empty States */
    .empty-state {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 3rem 1rem;
        text-align: center;
    }

    .empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background-color: var(--gray-light);
        color: var(--gray);
        font-size: 2rem;
        margin-bottom: 1.5rem;
    }

    .empty-title {
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: var(--dark);
    }

    .empty-description {
        color: var(--gray);
        margin-bottom: 1.5rem;
        max-width: 300px;
    }

    .btn-book {
        display: inline-flex;
        align-items: center;
        background: var(--gradient);
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 50px;
        font-weight: 600;
        text-decoration: none;
        transition: var(--transition);
    }

    .btn-book i {
        margin-right: 0.5rem;
    }

    .btn-book:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
    }

    /* Health Tips */
    .health-tips {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .tip-item {
        display: flex;
        align-items: flex-start;
        padding: 1rem 0;
        border-bottom: 1px solid var(--gray-light);
    }

    .tip-item:last-child {
        border-bottom: none;
    }

    .tip-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: var(--gradient-accent);
        color: white;
        margin-right: 1rem;
        flex-shrink: 0;
    }

    .tip-content {
        flex: 1;
    }

    .tip-title {
        font-size: 1rem;
        font-weight: 600;
        margin: 0 0 0.25rem 0;
        color: var(--dark);
    }

    .tip-description {
        font-size: 0.9rem;
        color: var(--gray);
        margin: 0;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .welcome-content {
            flex-direction: column;
            text-align: center;
        }

        .welcome-description {
            max-width: 100%;
        }

        .welcome-graphic {
            display: none;
        }

        .dashboard-grid {
            grid-template-columns: 1fr;
        }

        .card-header {
            padding: 1rem;
        }

        .card-body {
            padding: 1rem;
        }
    }
</style>
@endsection
