
@extends('layouts.master')

@section('content')
<div class="container mt-4">
    <h2>قائمة المستخدمين</h2>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>رقم المستخدم</th>
                <th>الاسم</th>
                <th>اللقب</th>
                <th>رقم الهاتف</th>
                <th>المستوى</th>
                <th>اسم المؤسسة</th>
                <th>البريد الإلكتروني</th>
                <th>الولاية</th>
                <th>البلدية</th>
                <th>الدور</th>
                <th>تاريخ التسجيل</th>
                <th>وصل الدفع</th>
                <th>حالة الوثيقة</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->lastname }}</td>
                <td>{{ $user->phone }}</td>
                <td>{{ $user->niveau }}</td>
                <td>{{ $user->etablissement }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->wilaya->name ?? '--' }}</td>
                <td>{{ $user->commune->name ?? '--' }}</td>
                <td>
                    <div class="badge bg-danger">
                        @if($user->getRoleNames()[0] == 'teacher')
                        أستاذ
                        @endif
                        @if($user->getRoleNames()[0] == 'admin')
                        مدير
                        @endif
                    </div>
                </td>
                <td>{{ $user->created_at->format('Y-m-d') }}</td>

                <!-- عرض وصل الدفع -->
                <td>
                    @if($user->receipt_path)
                        <a href="{{ asset('storage/' . $user->receipt_path) }}" target="_blank">
                            <img src="{{ asset('storage/' . $user->receipt_path) }}" width="80" style="border-radius: 5px;" alt="وصل الدفع">
                        </a>
                    @else
                        --
                    @endif
                </td>

                <!-- عرض حالة الوثيقة -->
                <td>
                    @if($user->receipt_status == 'pending') 
                        <span class="badge bg-warning">معلق</span>
                    @elseif($user->receipt_status == 'approved') 
                        <span class="badge bg-success">مقبول</span>
                    @elseif($user->receipt_status == 'rejected') 
                        <span class="badge bg-danger">مرفوض</span>
                    @endif
                </td>

                <!-- الإجراءات -->
                <td>
                    @if($user->receipt_status == 'pending')
                        <form id="receipt-action-{{ $user->id }}-approve" action="{{ route('admin.receipt.approve', $user->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="button" class="btn btn-success btn-sm" onclick="confirmAction({{ $user->id }}, 'approve')">موافقة</button>
                        </form>
                        <form id="receipt-action-{{ $user->id }}-reject" action="{{ route('admin.receipt.reject', $user->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="button" class="btn btn-danger btn-sm" onclick="confirmAction({{ $user->id }}, 'reject')">رفض</button>
                        </form>
                    @elseif($user->receipt_status == 'approved' || $user->receipt_status == 'rejected')
                        <form id="receipt-action-{{ $user->id }}-pending" action="{{ route('admin.receipt.pending', $user->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="button" class="btn btn-warning btn-sm" onclick="confirmAction({{ $user->id }}, 'pending')">إرجاع إلى معلق</button>
                        </form>
                    @endif
                </td>

            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- SweetAlert Script -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    function confirmAction(userId, action) {
        let message = (action === 'approve') ? "هل تريد حقًا قبول الوصل؟" :
                      (action === 'reject') ? "هل تريد رفض الوصل؟" :
                      "هل تريد إعادة الوصل إلى معلق؟";
        
        Swal.fire({
            title: "تأكيد العملية",
            text: message,
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "نعم، تأكيد",
            cancelButtonText: "إلغاء"
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(`receipt-action-${userId}-${action}`).submit();
            }
        });
    }
</script>

@endsection
