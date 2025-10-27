<x-layout>
    <x-slot:title>Detail Purchase Request</x-slot:title>

    @if (session('error'))
        <x-alert type="danger" :message="session('error')"></x-alert>
    @endif

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">Purchase Request {{ $purchaseRequest->pr_number }}</h4>
                        <a href="{{ route('purchase-requests.index') }}" class="btn btn-secondary">Kembali</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <table class="table table-sm">
                                <tr>
                                    <th width="150">Supplier</th>
                                    <td>{{ $purchaseRequest->supplier->name }}</td>
                                </tr>
                                <tr>
                                    <th>Dibuat Oleh</th>
                                    <td>{{ $purchaseRequest->creator->name }}</td>
                                </tr>
                                <tr>
                                    <th>Tanggal Dibuat</th>
                                    <td>{{ $purchaseRequest->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-sm">
                                <tr>
                                    <th width="150">Status</th>
                                    <td>
                                        @if ($purchaseRequest->status === 'PENDING')
                                            <span class="badge bg-warning">Menunggu Persetujuan</span>
                                        @elseif ($purchaseRequest->status === 'APPROVED')
                                            <span class="badge bg-success">Disetujui</span>
                                        @else
                                            <span class="badge bg-danger">Ditolak</span>
                                        @endif
                                    </td>
                                </tr>
                                @if ($purchaseRequest->approved_by)
                                <tr>
                                    <th>{{ $purchaseRequest->status === 'APPROVED' ? 'Disetujui' : 'Ditolak' }} Oleh</th>
                                    <td>{{ $purchaseRequest->approver->name }}</td>
                                </tr>
                                <tr>
                                    <th>Tanggal {{ $purchaseRequest->status === 'APPROVED' ? 'Disetujui' : 'Ditolak' }}</th>
                                    <td>{{ $purchaseRequest->approved_at->format('d/m/Y H:i') }}</td>
                                </tr>
                                @endif
                            </table>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Item</th>
                                    <th class="text-end">Jumlah</th>
                                    <th class="text-end">Harga</th>
                                    <th class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($purchaseRequest->items as $index => $item)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $item->item->name }}</td>
                                        <td class="text-end">{{ $item->quantity }}</td>
                                        <td class="text-end">@currency($item->price)</td>
                                        <td class="text-end">@currency($item->quantity * $item->price)</td>
                                    </tr>
                                @endforeach
                                <tr>
                                    <td colspan="4" class="text-end fw-bold">Total</td>
                                    <td class="text-end fw-bold">
                                        @currency($purchaseRequest->items->sum(function($item) {
                                            return $item->quantity * $item->price;
                                        }))
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    @if ($purchaseRequest->notes)
                        <div class="mt-4">
                            <h5>Catatan:</h5>
                            <p>{{ $purchaseRequest->notes }}</p>
                        </div>
                    @endif

                    @if ($purchaseRequest->status === 'PENDING' && auth()->user()->role === 'supervisor')
                        <div class="mt-4 text-end">
                            <form action="{{ route('purchase-requests.reject', $purchaseRequest) }}"
                                  method="POST"
                                  class="d-inline">
                                @csrf
                                <button type="submit"
                                        class="btn btn-danger"
                                        onclick="return confirm('Tolak PR ini?')">
                                    Tolak PR
                                </button>
                            </form>
                            <form action="{{ route('purchase-requests.approve', $purchaseRequest) }}"
                                  method="POST"
                                  class="d-inline">
                                @csrf
                                <button type="submit" 
                                        class="btn btn-success ms-2"
                                        onclick="return confirm('Setujui PR ini?')">
                                    Setujui PR
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-layout>