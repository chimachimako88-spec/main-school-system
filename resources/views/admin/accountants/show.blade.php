 @extends('layouts.admin')

 @section('title', 'Accountant Details')


 <style>
     :root {
         --primary: #2563eb;
         --sidebar: #111827;
         --background: #f5f7fb;
         --white: #fff;
         --text: #1f2937;
         --muted: #6b7280;
         --border: #e5e7eb;
         --success: #16a34a;
         --danger: #dc2626;
     }

     .main {
         width: 100%;
         min-width: 0;
         color: var(--text);
     }

     .content {
         padding: 30px;
         background: var(--background);
         min-height: calc(100vh - 70px);
     }

     .breadcrumb {
         color: var(--muted);
         font-size: 13px;
         margin-bottom: 25px;
     }

     .profile-header {
         background: var(--white);
         border: 1px solid var(--border);
         border-radius: 12px;
         padding: 25px;
         display: flex;
         align-items: center;
         justify-content: space-between;
         gap: 20px;
         margin-bottom: 20px;
     }

     .profile-left {
         display: flex;
         align-items: center;
         gap: 18px;
         min-width: 0;
     }

     .large-avatar {
         width: 75px;
         height: 75px;
         flex-shrink: 0;
         border-radius: 50%;
         background: #dbeafe;
         color: var(--primary);
         display: flex;
         align-items: center;
         justify-content: center;
         font-size: 24px;
         font-weight: bold;
         overflow: hidden;
     }

     .large-avatar img {
         width: 100%;
         height: 100%;
         object-fit: cover;
     }

     .profile-name {
         font-size: 23px;
         font-weight: bold;
         margin-bottom: 7px;
         overflow-wrap: anywhere;
     }

     .profile-meta {
         color: var(--muted);
         font-size: 13px;
     }

     .badge {
         display: inline-block;
         padding: 6px 11px;
         border-radius: 20px;
         font-size: 11px;
         font-weight: 600;
     }

     .badge-success {
         background: #dcfce7;
         color: #15803d;
     }

     .badge-danger {
         background: #fee2e2;
         color: #b91c1c;
     }

     .badge-info {
         background: #dbeafe;
         color: #1d4ed8;
     }

     .profile-actions {
         display: flex;
         flex-wrap: wrap;
         gap: 9px;
     }

     .btn {
         display: inline-flex;
         align-items: center;
         justify-content: center;
         padding: 10px 16px;
         border-radius: 7px;
         border: none;
         text-decoration: none;
         cursor: pointer;
         font-size: 13px;
         font-weight: 600;
     }

     .btn-primary {
         background: var(--primary);
         color: white;
     }

     .btn-secondary {
         background: #e5e7eb;
         color: #374151;
     }

     .btn-danger {
         background: #fee2e2;
         color: var(--danger);
     }

     .grid {
         display: grid;
         grid-template-columns: minmax(0, 2fr) minmax(260px, 1fr);
         gap: 20px;
     }

     .card {
         background: var(--white);
         border: 1px solid var(--border);
         border-radius: 12px;
         overflow: hidden;
         margin-bottom: 20px;
     }

     .card-header {
         padding: 18px 20px;
         border-bottom: 1px solid var(--border);
     }

     .card-header h3 {
         font-size: 16px;
         margin: 0;
     }

     .card-body {
         padding: 22px;
     }

     .details-grid {
         display: grid;
         grid-template-columns: repeat(2, minmax(0, 1fr));
     }

     .detail {
         padding: 14px 10px;
         border-bottom: 1px solid #f0f0f0;
         min-width: 0;
     }

     .detail-label {
         color: var(--muted);
         font-size: 11px;
         margin-bottom: 6px;
         text-transform: uppercase;
     }

     .detail-value {
         font-size: 14px;
         font-weight: 600;
         overflow-wrap: anywhere;
     }

     .stat-box {
         padding: 16px;
         background: #f9fafb;
         border-radius: 8px;
         margin-bottom: 12px;
         overflow-wrap: anywhere;
     }

     .stat-box small {
         color: var(--muted);
         display: block;
         margin-bottom: 5px;
     }

     .stat-box strong {
         font-size: 18px;
     }

     .security {
         display: flex;
         align-items: center;
         justify-content: space-between;
         gap: 12px;
         padding: 15px;
         border: 1px solid var(--border);
         border-radius: 8px;
         margin-bottom: 12px;
     }

     .security-left {
         display: flex;
         align-items: center;
         gap: 10px;
         min-width: 0;
     }

     .security-icon {
         width: 38px;
         height: 38px;
         flex-shrink: 0;
         border-radius: 8px;
         background: #dcfce7;
         color: var(--success);
         display: flex;
         align-items: center;
         justify-content: center;
     }

     .security small {
         display: block;
         font-size: 11px;
         color: var(--muted);
         margin-top: 4px;
     }

     .notes {
         color: #4b5563;
         line-height: 1.7;
         font-size: 13px;
         overflow-wrap: anywhere;
     }

     .alert {
         padding: 12px 16px;
         margin-bottom: 18px;
         border-radius: 8px;
         background: #dcfce7;
         color: #166534;
     }

     .action-form {
         margin: 0;
     }

     .full-width {
         width: 100%;
     }

     @media (max-width: 900px) {
         .grid {
             grid-template-columns: 1fr;
         }
     }

     @media (max-width: 750px) {
         .content {
             padding: 18px;
         }

         .profile-header {
             flex-direction: column;
             align-items: flex-start;
         }

         .details-grid {
             grid-template-columns: 1fr;
         }

         .profile-name {
             font-size: 20px;
         }

         .profile-actions {
             width: 100%;
         }
     }

     @media (max-width: 420px) {
         .profile-left {
             align-items: flex-start;
             gap: 12px;
         }

         .large-avatar {
             width: 58px;
             height: 58px;
             font-size: 20px;
         }

         .card-body {
             padding: 14px;
         }

         .security {
             align-items: flex-start;
         }
     }
 </style>


 @section('content')
     <main class="main">
         <section class="content">

             <div class="breadcrumb">
                 Finance / Accountants / <strong>Accountant Details</strong>
             </div>

             @if (session('status'))
                 <div class="alert">
                     {{ session('status') }}
                 </div>
             @endif

             <div class="profile-header">
                 <div class="profile-left">

                     <div class="large-avatar">
                         @if ($accountant->photo)
                             <img src="{{ asset('storage/' . $accountant->photo) }}"
                                 alt="{{ $accountant->full_name ?? trim($accountant->first_name . ' ' . $accountant->last_name) }}">
                         @else
                             {{ strtoupper(substr($accountant->first_name ?? '', 0, 1) . substr($accountant->last_name ?? '', 0, 1)) ?: 'A' }}
                         @endif
                     </div>

                     <div>
                         <div class="profile-name">
                             {{ $accountant->full_name ?? trim(($accountant->first_name ?? '') . ' ' . ($accountant->last_name ?? '')) }}
                         </div>

                         <div class="profile-meta">
                             {{ $accountant->position ?: 'Position not provided' }}
                             &bull;
                             {{ $accountant->accountant_no }}
                         </div>
                     </div>
                 </div>

                 <div class="profile-actions">
                     <a href="{{ route('admin.accountants.edit', $accountant) }}" class="btn btn-primary">
                         Edit
                     </a>

                     <a href="{{ route('admin.accountants.index') }}" class="btn btn-secondary">
                         Back
                     </a>
                 </div>
             </div>

             <div class="grid">
                 <div>

                     <div class="card">
                         <div class="card-header">
                             <h3>Personal Information</h3>
                         </div>

                         <div class="card-body">
                             <div class="details-grid">

                                 <div class="detail">
                                     <div class="detail-label">Accountant ID</div>
                                     <div class="detail-value">
                                         {{ $accountant->accountant_no }}
                                     </div>
                                 </div>

                                 <div class="detail">
                                     <div class="detail-label">Gender</div>
                                     <div class="detail-value">
                                         {{ $accountant->gender ?: 'Not provided' }}
                                     </div>
                                 </div>

                                 <div class="detail">
                                     <div class="detail-label">Date of Birth</div>
                                     <div class="detail-value">
                                         {{ $accountant->date_of_birth?->format('d F Y') ?? 'Not provided' }}
                                     </div>
                                 </div>

                                 <div class="detail">
                                     <div class="detail-label">Nationality</div>
                                     <div class="detail-value">
                                         {{ $accountant->nationality ?: 'Not provided' }}
                                     </div>
                                 </div>

                             </div>
                         </div>
                     </div>

                     <div class="card">
                         <div class="card-header">
                             <h3>Contact Information</h3>
                         </div>

                         <div class="card-body">
                             <div class="details-grid">

                                 <div class="detail">
                                     <div class="detail-label">Email Address</div>
                                     <div class="detail-value">
                                         {{ $accountant->email ?: $accountant->user?->email ?? 'Not provided' }}
                                     </div>
                                 </div>

                                 <div class="detail">
                                     <div class="detail-label">Phone Number</div>
                                     <div class="detail-value">
                                         {{ $accountant->phone_number ?? 'Not provided' }}
                                     </div>
                                 </div>

                                 <div class="detail">
                                     <div class="detail-label">Alternate Phone</div>
                                     <div class="detail-value">
                                         {{ $accountant->alternate_phone ?? 'Not provided' }}
                                     </div>
                                 </div>

                                 <div class="detail">
                                     <div class="detail-label">Address</div>
                                     <div class="detail-value">
                                         {{ $accountant->address ?? 'Not provided' }}
                                     </div>
                                 </div>

                                 <div class="detail">
                                     <div class="detail-label">City</div>
                                     <div class="detail-value">
                                         {{ $accountant->city ?? 'Not provided' }}
                                     </div>
                                 </div>

                                 <div class="detail">
                                     <div class="detail-label">State</div>
                                     <div class="detail-value">
                                         {{ $accountant->state ?? 'Not provided' }}
                                     </div>
                                 </div>

                             </div>
                         </div>
                     </div>

                     <div class="card">
                         <div class="card-header">
                             <h3>Employment Information</h3>
                         </div>

                         <div class="card-body">
                             <div class="details-grid">

                                 <div class="detail">
                                     <div class="detail-label">Position</div>
                                     <div class="detail-value">
                                         {{ $accountant->position ?: 'Not provided' }}
                                     </div>
                                 </div>

                                 <div class="detail">
                                     <div class="detail-label">Qualification</div>
                                     <div class="detail-value">
                                         {{ $accountant->qualification ?? 'Not provided' }}
                                     </div>
                                 </div>

                                 <div class="detail">
                                     <div class="detail-label">Specialization</div>
                                     <div class="detail-value">
                                         {{ $accountant->specialization ?? 'Not provided' }}
                                     </div>
                                 </div>

                                 <div class="detail">
                                     <div class="detail-label">Status</div>
                                     <div class="detail-value">
                                         @php
                                             $statusValue =
                                                 $accountant->status instanceof \BackedEnum
                                                     ? $accountant->status->value
                                                     : (string) $accountant->status;

                                             $isActive = in_array(
                                                 strtolower($statusValue),
                                                 ['active', 'is_active'],
                                                 true,
                                             );
                                         @endphp

                                         <span class="badge {{ $isActive ? 'badge-success' : 'badge-danger' }}">
                                             {{ $accountant->status?->label() ?? ucfirst(str_replace('_', ' ', $statusValue)) }}
                                         </span>
                                     </div>
                                 </div>

                                 <div class="detail">
                                     <div class="detail-label">Username</div>
                                     <div class="detail-value">
                                         {{ $accountant->user?->username ?? 'Not provided' }}
                                     </div>
                                 </div>

                             </div>
                         </div>
                     </div>

                     <div class="card">
                         <div class="card-header">
                             <h3>Notes</h3>
                         </div>

                         <div class="card-body">
                             <div class="notes">
                                 {{ $accountant->notes ?: 'No additional notes.' }}
                             </div>
                         </div>
                     </div>

                 </div>

                 <div>

                     <div class="card">
                         <div class="card-header">
                             <h3>Account Summary</h3>
                         </div>

                         <div class="card-body">

                             <div class="stat-box">
                                 <small>Accountant ID</small>
                                 <strong>
                                     {{ $accountant->accountant_no }}
                                 </strong>
                             </div>

                             <div class="stat-box">
                                 <small>Position</small>
                                 <strong>{{ $accountant->position ?: 'Not provided' }}</strong>
                             </div>

                             <div class="stat-box">
                                 <small>Account Status</small>
                                 <strong>
                                     {{ $accountant->status?->label() ?? ucfirst(str_replace('_', ' ', $statusValue)) }}
                                 </strong>
                             </div>

                         </div>
                     </div>

                     <div class="card">
                         <div class="card-header">
                             <h3>Account Security</h3>
                         </div>

                         <div class="card-body">

                             <div class="security">
                                 <div class="security-left">
                                     <div class="security-icon">✓</div>
                                     <div>
                                         <strong>Password</strong>
                                         <small>Password is never displayed</small>
                                     </div>
                                 </div>

                                 @if ($accountant->user && $accountant->user->password)
                                     <span class="badge badge-success">Set</span>
                                 @else
                                     <span class="badge badge-danger">Not Set</span>
                                 @endif
                             </div>

                             <div class="security">
                                 <div class="security-left">
                                     <div class="security-icon">🔐</div>
                                     <div>
                                         <strong>Username</strong>
                                         <small>Login username</small>
                                     </div>
                                 </div>

                                 <strong>
                                     {{ $accountant->user?->username ?? 'Not set' }}
                                 </strong>
                             </div>

                         </div>
                     </div>

                     <div class="card">
                         <div class="card-header">
                             <h3>Quick Actions</h3>
                         </div>

                         <div class="card-body">

                             <a href="{{ route('admin.accountants.edit', $accountant) }}"
                                 class="btn btn-primary full-width">
                                 Edit Accountant
                             </a>

                             <br><br>

                             <form action="{{ route('admin.accountants.destroy', $accountant) }}" method="POST"
                                 class="action-form"
                                 onsubmit="return confirm('Are you sure you want to delete this accountant profile?');">
                                 @csrf
                                 @method('DELETE')

                                 <button type="submit" class="btn btn-danger full-width">
                                     Delete Accountant
                                 </button>
                             </form>

                         </div>
                     </div>

                 </div>
             </div>
         </section>
     </main>
 @endsection
