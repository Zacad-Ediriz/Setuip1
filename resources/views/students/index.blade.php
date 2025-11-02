<x-app-layout>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
        <x-app.navbar />

        <div class="container-fluid py-4 px-5">
            <div class="row">
                <div class="col-12">
                    <div class="card border shadow-xs mb-4">
                        <div class="card-header border-bottom pb-0 d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="font-weight-semibold text-lg mb-0">Students List</h6>
                                <p class="text-sm">Manage and monitor all student records</p>
                            </div>
                            <a href="{{ route('students.create') }}" class="btn btn-sm btn-dark d-flex align-items-center">
                                <span class="btn-inner--icon me-2">➕</span>
                                <span class="btn-inner--text">Add Student</span>
                            </a>
                        </div>

                        <div class="card-body px-0 py-0">
                            <div class="table-responsive p-0">
                                <table class="table align-items-center mb-0">
                                    <thead class="bg-gray-100">
                                        <tr>
                                            <th class="text-secondary text-xs font-weight-semibold opacity-7">Name</th>
                                            <th class="text-secondary text-xs font-weight-semibold opacity-7">Gender</th>
                                            <th class="text-secondary text-xs font-weight-semibold opacity-7">School</th>
                                            <th class="text-secondary text-xs font-weight-semibold opacity-7">Payment</th>
                                            <th class="text-secondary text-xs font-weight-semibold opacity-7">Status</th>
                                            <th class="text-secondary text-xs font-weight-semibold opacity-7">Graduated</th>
                                            <th class="text-center text-secondary text-xs font-weight-semibold opacity-7">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($students as $student)
                                            <tr>
                                                <td>
                                                    <div class="d-flex px-2 py-1">
                                                        <div class="d-flex flex-column justify-content-center">
                                                            <h6 class="mb-0 text-sm">{{ $student->name }}</h6>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <p class="text-sm font-weight-normal mb-0">{{ ucfirst($student->gender) }}</p>
                                                </td>
                                                <td>
                                                    <p class="text-sm font-weight-normal mb-0">{{ $student->school->name ?? '-' }}</p>
                                                </td>
                                                <td>
                                                    <p class="text-sm font-weight-normal mb-0">${{ number_format($student->payment_amount, 2) }}</p>
                                                </td>
                                                <td class="text-sm">
                                                    @if ($student->payment_status == 'paid')
                                                        <span class="badge badge-sm border border-success text-success bg-success">Paid</span>
                                                    @else
                                                        <span class="badge badge-sm border border-danger text-danger bg-danger">Unpaid</span>
                                                    @endif
                                                </td>
                                                <td class="text-sm">
                                                    {{ $student->graduated ? 'Yes' : 'No' }}
                                                </td>
                                                <td class="align-middle text-center">
                                                    <a href="{{ route('students.edit', $student) }}" class="text-secondary font-weight-bold text-xs me-2">
                                                        ✏️ Edit
                                                    </a>
                                                    <form action="{{ route('students.destroy', $student) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" onclick="return confirm('Are you sure?')" class="text-danger font-weight-bold text-xs border-0 bg-transparent">
                                                            🗑 Delete
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center py-4">No students found.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <div class="border-top py-3 px-3 d-flex align-items-center">
                                <p class="font-weight-semibold mb-0 text-dark text-sm">
                                    Showing {{ $students->firstItem() }} to {{ $students->lastItem() }} of {{ $students->total() }} students
                                </p>
                                <div class="ms-auto">
                                    {{ $students->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <x-app.footer />
        </div>
    </main>
</x-app-layout>
