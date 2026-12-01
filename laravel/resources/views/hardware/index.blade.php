@extends('layouts.app')

@section('title', 'Hardware catalog')

@section('content')
    @php
        $categoryColors = [
            'Sensor' => 'bg-sky-50 text-sky-700 border-sky-200',
            'Microcontroller' => 'bg-blue-50 text-blue-700 border-blue-200',
            'Fertigation' => 'bg-cyan-50 text-cyan-700 border-cyan-200',
            'Network' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
            'Machinery' => 'bg-amber-50 text-amber-700 border-amber-200',
        ];
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-200 pb-4">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900 tracking-tight">Hardware catalog</h1>
                <p class="mt-1 text-sm text-slate-500">Manage equipment, supplier details, and bill-of-material estimates.</p>
            </div>
            <button id="open-add-btn" type="button" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-500 text-white font-semibold text-sm px-4 py-2.5 rounded-lg shadow-sm">
                <i data-lucide="package-plus" class="w-4 h-4"></i>
                Add item
            </button>
        </div>

        <section id="item-form-container" class="{{ $errors->any() ? '' : 'hidden' }} bg-white border border-slate-200 rounded-xl p-5 sm:p-6 shadow-sm" aria-label="Hardware item form">
            <div class="flex items-center justify-between border-b border-slate-200 pb-3 mb-4">
                <h2 id="form-title" class="text-base font-semibold text-slate-800">
                    {{ $editingItem ? 'Edit hardware item' : 'Add hardware item' }}
                </h2>
                <button type="button" id="close-form-btn" class="text-slate-500 hover:text-slate-900 text-sm inline-flex items-center gap-1">
                    <i data-lucide="x" class="w-4 h-4"></i> Close
                </button>
            </div>

            <form id="item-form"
                  method="POST"
                  action="{{ $editingItem ? route('hardware.update', $editingItem) : route('hardware.store') }}"
                  data-create-url="{{ route('hardware.store') }}"
                  data-update-url="{{ url('/hardware/__ID__') }}"
                  class="space-y-4">
                @csrf
                <input type="hidden" name="_method" id="form-method" value="{{ $editingItem ? 'PUT' : '' }}">
                <input type="hidden" name="item_id" id="form-item-id" value="{{ old('item_id', $editingItem?->id) }}">

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2">
                        <label for="input-item-name" class="block text-sm font-medium text-slate-700 mb-1">Item name *</label>
                        <input type="text" name="item_name" id="input-item-name" required maxlength="200" value="{{ old('item_name', $editingItem?->item_name) }}" placeholder="e.g. SHT40 Temperature & Humidity Sensor" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:border-blue-500">
                    </div>
                    <div>
                        <label for="input-category" class="block text-sm font-medium text-slate-700 mb-1">Category *</label>
                        <select name="category" id="input-category" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:border-blue-500">
                            <option value="">Select category</option>
                            @foreach (['Sensor', 'Microcontroller', 'Fertigation', 'Network', 'Machinery'] as $option)
                                <option value="{{ $option }}" @selected(old('category', $editingItem?->category) === $option)>{{ $option }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label for="input-supplier-id" class="block text-sm font-medium text-slate-700 mb-1">Supplier *</label>
                        <select name="supplier_id" id="input-supplier-id" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:border-blue-500">
                            <option value="">Select supplier</option>
                            @foreach ($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" @selected((string) old('supplier_id', $editingItem?->supplier_id) === (string) $supplier->id)>{{ $supplier->supplier_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="input-unit-cost" class="block text-sm font-medium text-slate-700 mb-1">Unit price (RM) *</label>
                        <input type="number" step="0.01" min="0" name="unit_cost" id="input-unit-cost" required value="{{ old('unit_cost', $editingItem?->unit_cost) }}" placeholder="0.00" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:border-blue-500">
                    </div>
                    <div>
                        <label for="input-lead-time" class="block text-sm font-medium text-slate-700 mb-1">Lead time (days)</label>
                        <input type="number" min="1" max="65535" name="lead_time_days" id="input-lead-time" value="{{ old('lead_time_days', $editingItem?->lead_time_days ?? 7) }}" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:border-blue-500">
                    </div>
                </div>

                <div>
                    <label for="input-specifications" class="block text-sm font-medium text-slate-700 mb-1">Specifications</label>
                    <textarea name="specifications" id="input-specifications" rows="2" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:border-blue-500">{{ old('specifications', $editingItem?->specifications) }}</textarea>
                </div>

                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <button type="submit" id="submit-btn" class="bg-blue-600 hover:bg-blue-500 text-white font-semibold text-sm px-4 py-2.5 rounded-lg">
                        {{ $editingItem ? 'Update item' : 'Save item' }}
                    </button>
                    <button type="button" id="cancel-btn" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium text-sm px-4 py-2.5 rounded-lg">
                        Cancel
                    </button>
                </div>
            </form>
        </section>

        <section class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm" aria-label="Hardware search and filters">
            <form method="GET" action="{{ route('hardware.index') }}" class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex flex-col sm:flex-row flex-wrap gap-3 w-full md:w-auto md:flex-1">
                    <label class="relative min-w-0 sm:min-w-[240px] flex-1">
                        <span class="sr-only">Search hardware</span>
                        <input type="search" name="q" value="{{ $search }}" placeholder="Search items, suppliers, or specs..." class="w-full border border-slate-300 rounded-lg px-3 py-2 pl-9 text-sm focus:border-blue-500">
                        <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-2.5"></i>
                    </label>
                    <select name="category" class="border border-slate-300 rounded-lg px-3 py-2 text-sm focus:border-blue-500">
                        <option value="">All categories</option>
                        @foreach (['Sensor', 'Microcontroller', 'Fertigation', 'Network', 'Machinery'] as $option)
                            <option value="{{ $option }}" @selected($category === $option)>{{ $option }}</option>
                        @endforeach
                    </select>
                    <select name="supplier_id" class="border border-slate-300 rounded-lg px-3 py-2 text-sm focus:border-blue-500">
                        <option value="">All suppliers</option>
                        @foreach ($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" @selected($supplierId === $supplier->id)>{{ $supplier->supplier_name }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg px-4 py-2 text-sm font-medium">Filter</button>
                    @if ($search !== '' || $category !== '' || $supplierId > 0)
                        <a href="{{ route('hardware.index') }}" class="self-center text-sm text-blue-700 hover:underline">Clear filters</a>
                    @endif
                </div>
                <p class="text-sm text-slate-500 flex-shrink-0"><span class="font-semibold text-slate-800">{{ $items->count() }}</span> items found</p>
            </form>
        </section>

        <section id="bom-panel" class="hidden bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm" aria-label="Bill of materials">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 px-5 py-4 border-b border-slate-200 bg-slate-50">
                <div>
                    <h2 class="text-base font-semibold text-slate-800">Bill of materials</h2>
                    <p class="text-xs text-slate-500 mt-1"><span id="bom-item-count">0</span> units selected</p>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="window.print()" class="px-3 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-lg text-sm font-semibold">Print BOM</button>
                    <button type="button" onclick="clearBom()" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-sm">Clear</button>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 text-slate-600 text-xs font-semibold uppercase tracking-wide">
                            <th class="py-3 px-4">Item</th>
                            <th class="py-3 px-4">Category / supplier</th>
                            <th class="py-3 px-4 text-right">Unit price</th>
                            <th class="py-3 px-4">Quantity</th>
                            <th class="py-3 px-4 text-right">Line total</th>
                            <th class="py-3 px-4 print:hidden"></th>
                        </tr>
                    </thead>
                    <tbody id="bom-items" class="divide-y divide-slate-100 text-sm"></tbody>
                    <tfoot>
                        <tr class="border-t border-slate-200">
                            <th colspan="4" class="py-3 px-4 text-right text-slate-700">Estimated total</th>
                            <th id="bom-total" class="py-3 px-4 text-right font-bold text-slate-900">RM 0.00</th>
                            <th class="print:hidden"></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </section>

        <section class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm" aria-label="Hardware items">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 text-slate-600 text-xs font-semibold uppercase tracking-wide border-b border-slate-200">
                            <th class="py-3 px-4">Code</th>
                            <th class="py-3 px-4">Item / supplier</th>
                            <th class="py-3 px-4">Category</th>
                            <th class="py-3 px-4">Lead time</th>
                            <th class="py-3 px-4 text-right">Unit price</th>
                            <th class="py-3 px-4 text-center">BOM quantity</th>
                            <th class="py-3 px-4 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse ($items as $item)
                            @php($badge = $categoryColors[$item->category] ?? 'bg-slate-50 text-slate-700 border-slate-200')
                            <tr class="hover:bg-slate-50 transition-colors"
                                data-item-id="{{ $item->id }}"
                                data-item-name="{{ $item->item_name }}"
                                data-item-category="{{ $item->category }}"
                                data-item-supplier-id="{{ $item->supplier_id }}"
                                data-item-supplier="{{ $item->supplier?->supplier_name ?? 'N/A' }}"
                                data-item-unit-cost="{{ $item->unit_cost }}"
                                data-item-specifications="{{ $item->specifications }}">
                                <td class="py-3.5 px-4 text-xs font-semibold text-blue-700 select-all">HW-{{ str_pad((string) $item->id, 3, '0', STR_PAD_LEFT) }}</td>
                                <td class="py-3.5 px-4 min-w-64">
                                    <div class="font-semibold text-slate-900">{{ $item->item_name }}</div>
                                    <div class="text-xs text-slate-500 mt-0.5">{{ $item->specifications }}</div>
                                    <div class="text-xs text-slate-500 mt-1">
                                        {{ $item->supplier?->supplier_name ?? 'N/A' }}
                                        @if ($item->supplier)
                                            · {{ $item->supplier->contact_person }}
                                            · {{ $item->supplier->email }}
                                            · {{ $item->supplier->phone_number }}
                                            · {{ $item->supplier->location }}
                                        @endif
                                    </div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold border {{ $badge }}">{{ $item->category }}</span>
                                </td>
                                <td class="py-3.5 px-4 text-slate-600 whitespace-nowrap">{{ $item->lead_time_days }} days</td>
                                <td class="py-3.5 px-4 text-right font-semibold text-slate-900 whitespace-nowrap">RM {{ number_format((float) $item->unit_cost, 2) }}</td>
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <input type="number" min="1" step="1" value="1" id="bom-quantity-{{ $item->id }}" aria-label="Quantity for {{ $item->item_name }}" class="w-16 border border-slate-300 rounded-lg px-2 py-1 text-center text-sm">
                                        <button type="button" onclick="addToBom({{ $item->id }})" class="px-2.5 py-1.5 bg-cyan-50 hover:bg-cyan-100 text-cyan-800 border border-cyan-200 rounded-lg text-xs font-medium">Add</button>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <button type="button" onclick="editHardware(this.closest('tr'))" class="px-2.5 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 rounded-lg text-xs font-medium">Edit</button>
                                        <form method="POST" action="{{ route('hardware.destroy', $item) }}" onsubmit="return confirm('Delete this item?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1.5 bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 rounded-lg text-xs font-medium">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-10 px-4 text-center text-slate-500">No hardware items found matching your filters.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        const formContainer = document.getElementById('item-form-container');
        const itemForm = document.getElementById('item-form');
        const formTitle = document.getElementById('form-title');
        const formMethod = document.getElementById('form-method');
        const formItemId = document.getElementById('form-item-id');
        const submitButton = document.getElementById('submit-btn');
        const bomPanel = document.getElementById('bom-panel');
        const bomItemsBody = document.getElementById('bom-items');
        const bomItemCount = document.getElementById('bom-item-count');
        const bomTotal = document.getElementById('bom-total');
        const bomEntries = new Map();

        function resetItemForm() {
            itemForm.reset();
            itemForm.action = itemForm.dataset.createUrl;
            formMethod.value = '';
            formItemId.value = '';
            document.getElementById('input-item-name').value = '';
            document.getElementById('input-category').value = '';
            document.getElementById('input-supplier-id').value = '';
            document.getElementById('input-unit-cost').value = '';
            document.getElementById('input-lead-time').value = '7';
            document.getElementById('input-specifications').value = '';
            formTitle.textContent = 'Add hardware item';
            submitButton.textContent = 'Save item';
        }

        function showItemForm() {
            formContainer.classList.remove('hidden');
            formContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        function hideItemForm() {
            formContainer.classList.add('hidden');
            resetItemForm();
        }

        document.getElementById('open-add-btn').addEventListener('click', () => {
            resetItemForm();
            showItemForm();
            document.getElementById('input-item-name').focus();
        });
        document.getElementById('close-form-btn').addEventListener('click', hideItemForm);
        document.getElementById('cancel-btn').addEventListener('click', hideItemForm);

        function editHardware(row) {
            resetItemForm();
            itemForm.action = itemForm.dataset.updateUrl.replace('__ID__', encodeURIComponent(row.dataset.itemId));
            formMethod.value = 'PUT';
            formItemId.value = row.dataset.itemId;
            document.getElementById('input-item-name').value = row.dataset.itemName;
            document.getElementById('input-category').value = row.dataset.itemCategory;
            document.getElementById('input-supplier-id').value = row.dataset.itemSupplierId;
            document.getElementById('input-unit-cost').value = row.dataset.itemUnitCost;
            document.getElementById('input-specifications').value = row.dataset.itemSpecifications;
            formTitle.textContent = 'Edit hardware item';
            submitButton.textContent = 'Update item';
            showItemForm();
        }

        function formatCurrency(amount) {
            return 'RM ' + amount.toLocaleString('en-MY', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        function addToBom(itemId) {
            const row = document.querySelector('[data-item-id="' + itemId + '"]');
            const quantityInput = document.getElementById('bom-quantity-' + itemId);
            const quantity = Number(quantityInput.value);

            if (!Number.isSafeInteger(quantity) || quantity < 1) {
                quantityInput.setCustomValidity('Enter a whole number greater than zero.');
                quantityInput.reportValidity();
                return;
            }

            quantityInput.setCustomValidity('');
            const existing = bomEntries.get(itemId);
            bomEntries.set(itemId, {
                name: row.dataset.itemName,
                category: row.dataset.itemCategory,
                supplier: row.dataset.itemSupplier,
                unitCost: Number(row.dataset.itemUnitCost),
                quantity: quantity + (existing ? existing.quantity : 0),
            });
            renderBom();
        }

        function renderBom() {
            bomItemsBody.replaceChildren();
            let unitCount = 0;
            let total = 0;

            bomEntries.forEach((item, itemId) => {
                unitCount += item.quantity;
                total += item.quantity * item.unitCost;
                const row = document.createElement('tr');
                const itemCell = document.createElement('td');
                itemCell.className = 'py-3 px-4 font-semibold text-slate-800';
                itemCell.textContent = item.name;
                row.appendChild(itemCell);

                const supplierCell = document.createElement('td');
                supplierCell.className = 'py-3 px-4 text-slate-600';
                supplierCell.textContent = item.category + ' / ' + item.supplier;
                row.appendChild(supplierCell);

                const priceCell = document.createElement('td');
                priceCell.className = 'py-3 px-4 text-right text-slate-600';
                priceCell.textContent = formatCurrency(item.unitCost);
                row.appendChild(priceCell);

                const quantityCell = document.createElement('td');
                quantityCell.className = 'py-3 px-4';
                const quantityInput = document.createElement('input');
                quantityInput.type = 'number';
                quantityInput.min = '1';
                quantityInput.step = '1';
                quantityInput.value = String(item.quantity);
                quantityInput.setAttribute('aria-label', 'Quantity for ' + item.name);
                quantityInput.className = 'w-20 border border-slate-300 rounded-lg px-2 py-1 text-center text-sm print:hidden';
                quantityInput.addEventListener('change', () => {
                    const nextQuantity = Number(quantityInput.value);
                    if (!Number.isSafeInteger(nextQuantity) || nextQuantity < 1) {
                        quantityInput.value = String(item.quantity);
                        return;
                    }
                    item.quantity = nextQuantity;
                    renderBom();
                });
                quantityCell.appendChild(quantityInput);
                const printedQuantity = document.createElement('span');
                printedQuantity.textContent = String(item.quantity);
                printedQuantity.className = 'hidden print:inline';
                quantityCell.appendChild(printedQuantity);
                row.appendChild(quantityCell);

                const lineTotalCell = document.createElement('td');
                lineTotalCell.className = 'py-3 px-4 text-right font-semibold text-slate-800';
                lineTotalCell.textContent = formatCurrency(item.quantity * item.unitCost);
                row.appendChild(lineTotalCell);

                const removeCell = document.createElement('td');
                removeCell.className = 'py-3 px-4 text-right print:hidden';
                const removeButton = document.createElement('button');
                removeButton.type = 'button';
                removeButton.textContent = 'Remove';
                removeButton.className = 'text-red-700 hover:underline';
                removeButton.addEventListener('click', () => {
                    bomEntries.delete(itemId);
                    renderBom();
                });
                removeCell.appendChild(removeButton);
                row.appendChild(removeCell);
                bomItemsBody.appendChild(row);
            });

            bomItemCount.textContent = String(unitCount);
            bomTotal.textContent = formatCurrency(total);
            bomPanel.classList.toggle('hidden', bomEntries.size === 0);
        }

        function clearBom() {
            bomEntries.clear();
            renderBom();
        }
    </script>
    <style>
        @media print {
            body * { visibility: hidden !important; }
            #bom-panel, #bom-panel * { visibility: visible !important; }
            #bom-panel {
                display: block !important;
                position: absolute;
                inset: 0;
                width: 100%;
                background: #fff !important;
                color: #111 !important;
                border: 0 !important;
                box-shadow: none !important;
            }
            #bom-panel * { color: #111 !important; border-color: #777 !important; }
            #bom-panel button, #bom-panel input { display: none !important; }
        }
    </style>
@endpush
