<x-layout>
    <x-slot:title>Buat Purchase Request</x-slot:title>

    @if (session('error'))
        <x-alert type="danger" :message="session('error')"></x-alert>
    @endif

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Form Purchase Request</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('purchase-requests.store') }}" method="POST" id="prForm">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="supplier_id" class="form-label">Supplier</label>
                            <select name="supplier_id" id="supplier_id" class="form-select @error('supplier_id') is-invalid @enderror" required>
                                <option value="">Pilih Supplier</option>
                                @foreach($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}" 
                                            data-items='@json($supplier->products)'>
                                        {{ $supplier->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('supplier_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Item yang Diminta</label>
                            <div id="itemContainer">
                                <!-- Items will be added here dynamically -->
                            </div>
                            <button type="button" class="btn btn-secondary mt-2" id="addItem">
                                + Tambah Item
                            </button>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Catatan</label>
                            <textarea name="notes" id="notes" rows="3" 
                                      class="form-control @error('notes') is-invalid @enderror">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="text-end">
                            <a href="{{ route('purchase-requests.index') }}" class="btn btn-secondary me-2">Batal</a>
                            <button type="submit" class="btn btn-primary">Simpan PR</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        let itemTemplate = `
            <div class="item-row border rounded p-3 mb-2">
                <div class="row">
                    <div class="col-md-4 mb-2">
                        <label class="form-label">Item</label>
                        <select name="items[{index}][item_id]" class="form-select item-select" required>
                            <option value="">Pilih Item</option>
                        </select>
                    </div>
                    <div class="col-md-3 mb-2">
                        <label class="form-label">Jumlah</label>
                        <input type="number" name="items[{index}][quantity]" class="form-control" required min="1">
                    </div>
                    <div class="col-md-3 mb-2">
                        <label class="form-label">Harga</label>
                        <input type="number" name="items[{index}][price]" class="form-control" required min="0" step="0.01">
                    </div>
                    <div class="col-md-2 mb-2 d-flex align-items-end">
                        <button type="button" class="btn btn-danger remove-item">Hapus</button>
                    </div>
                </div>
            </div>
        `;

        let itemCount = 0;
        let supplierItems = {};

        $(document).ready(function() {
            // Handle supplier change
            $('#supplier_id').change(function() {
                let $selected = $(this).find(':selected');
                let items = $selected.data('items') || [];
                supplierItems = items;
                updateAllItemSelects();
            });

            // Add new item row
            $('#addItem').click(function() {
                let newRow = itemTemplate.replace(/{index}/g, itemCount++);
                $('#itemContainer').append(newRow);
                updateAllItemSelects();
            });

            // Remove item row
            $(document).on('click', '.remove-item', function() {
                $(this).closest('.item-row').remove();
            });

            // Form validation
            $('#prForm').submit(function(e) {
                if ($('.item-row').length === 0) {
                    e.preventDefault();
                    alert('Tambahkan minimal 1 item!');
                }
            });
        });

        function updateAllItemSelects() {
            $('.item-select').each(function() {
                let $select = $(this);
                let currentValue = $select.val();
                
                $select.empty().append('<option value="">Pilih Item</option>');
                
                supplierItems.forEach(function(item) {
                    $select.append(`<option value="${item.id}">${item.name}</option>`);
                });

                if (currentValue) {
                    $select.val(currentValue);
                }
            });
        }
    </script>
    @endpush
</x-layout>