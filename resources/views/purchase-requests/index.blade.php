<x-layout>
    <x-slot:title>Purchase Request</x-slot:title>

    @if (session('success'))
        <x-alert type="success" :message="session('success')"></x-alert>
    @endif

    @if (session('error'))
        <x-alert type="danger" :message="session('error')"></x-alert>
    @endif

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title float-start">Daftar Purchase Request</h4>
                    <a href="{{ route('purchase-request.create') }}" class="btn btn-primary float-end">
                        <i class="mdi mdi-plus"></i> Buat PR Baru
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered" id="pr-table">
                            <thead>
                                <tr>
                                    <th>No PR</th>
                                    <th>Supplier</th>
                                    <th>Dibuat Oleh</th>
                                    <th>Status</th>
                                    <th>Tanggal Dibuat</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($requests as $pr)
                                    <tr>
                                        <td>{{ $pr->pr_number }}</td>
                                        <td>{{ $pr->supplier->name }}</td>
                                        <td>{{ $pr->creator->name }}</td>
                                        <td>
                                            @if ($pr->isPending())
                                                <span class="badge bg-warning">Menunggu Persetujuan</span>
                                            @elseif ($pr->isApproved())
                                                <span class="badge bg-success">Disetujui</span>
                                            @elseif ($pr->isRejected())
                                                <span class="badge bg-danger">Ditolak</span>
                                            @endif
                                        </td>
                                        <td>{{ $pr->created_at->format('d/m/Y H:i') }}</td>
                                        <td>
                                            <a href="{{ route('purchase-request.show', $pr) }}" 
                                               class="btn btn-info btn-sm">
                                               <i class="mdi mdi-eye"></i>
                                            </a>

                                            @if ($pr->isPending())
                                                <a href="{{ route('purchase-request.edit', $pr) }}"
                                                   class="btn btn-warning btn-sm">
                                                    <i class="mdi mdi-pencil"></i>
                                                </a>

                                                <form action="{{ route('purchase-request.destroy', $pr) }}"
                                                      method="POST"
                                                      class="d-inline"
                                                      onsubmit="return confirm('Yakin ingin menghapus PR ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">
                                                        <i class="mdi mdi-trash-can"></i>
                                                    </button>
                                                </form>
                                            @endif

                                            @if (auth()->user()->role === 'supervisor' && $pr->isPending())
                                                <form action="{{ route('purchase-request.approve', $pr) }}"
                                                      method="POST"
                                                      class="d-inline">
                                                    @csrf
                                                    <button type="submit" 
                                                            class="btn btn-success btn-sm"
                                                            onclick="return confirm('Setujui PR ini?')">
                                                        <i class="mdi mdi-check"></i>
                                                    </button>
                                                </form>
                                                <form action="{{ route('purchase-request.reject', $pr) }}"
                                                      method="POST"
                                                      class="d-inline">
                                                    @csrf
                                                    <button type="submit"
                                                            class="btn btn-danger btn-sm"
                                                            onclick="return confirm('Tolak PR ini?')">
                                                        <i class="mdi mdi-close"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">Tidak ada data</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        {{ $requests->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        $(document).ready(function() {
            $('#pr-table').DataTable({
                "language": datatableLanguageOptions,
                "pageLength": 10,
                "ordering": true,
                "responsive": true,
                "order": [[4, 'desc']] // Sort by Tanggal Dibuat column
            });
        });
    </script>
    @endpush
</x-layout>