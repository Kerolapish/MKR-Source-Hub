@extends('layouts.app')

@section('title', 'Contractors')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        @if ($historyId > 0)
            <section class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm" aria-label="Contractor project history">
                <div class="flex items-center justify-between gap-4 px-5 py-4 border-b border-slate-200 bg-slate-50">
                    <div>
                        <h2 class="text-base font-semibold text-slate-800">
                            {{ $historyContractor?->company_name ?? 'Contractor not found' }}
                        </h2>
                        <p class="text-xs text-slate-500 mt-1">Project engagement history</p>
                    </div>
                    <a href="{{ route('contractors.index') }}" class="text-sm text-blue-700 hover:underline">Close history</a>
                </div>

                @if (!$historyContractor)
                    <p class="px-5 py-6 text-sm text-slate-500">This contractor could not be found.</p>
                @elseif ($projectHistory->isEmpty())
                    <p class="px-5 py-6 text-sm text-slate-500">No project engagements have been recorded for this contractor.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50 text-slate-600 text-xs font-semibold uppercase tracking-wide">
                                    <th class="py-3 px-4">Project / client</th>
                                    <th class="py-3 px-4">Role</th>
                                    <th class="py-3 px-4">Period</th>
                                    <th class="py-3 px-4">Status</th>
                                    <th class="py-3 px-4 text-right">Contract value</th>
                                    <th class="py-3 px-4">Remarks</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-sm">
                                @foreach ($projectHistory as $project)
                                    <tr>
                                        <td class="py-3 px-4">
                                            <div class="font-semibold text-slate-800">{{ $project->project_title }}</div>
                                            <div class="text-slate-500 mt-1">{{ $project->client_agency }}</div>
                                        </td>
                                        <td class="py-3 px-4 text-slate-600">{{ $project->pivot->role_assigned }}</td>
                                        <td class="py-3 px-4 text-slate-600 whitespace-nowrap">{{ $project->start_date }} – {{ $project->end_date }}</td>
                                        <td class="py-3 px-4 text-slate-600">{{ $project->status }}</td>
                                        <td class="py-3 px-4 text-right text-slate-800 whitespace-nowrap">RM {{ number_format((float) $project->pivot->contract_value, 2) }}</td>
                                        <td class="py-3 px-4 text-slate-500">{{ $project->pivot->remarks }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        @endif

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-200 pb-4">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900 tracking-tight">Contractors</h1>
                <p class="mt-1 text-sm text-slate-500">Manage registered companies and review project history.</p>
            </div>
            <button id="open-add-btn" type="button" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-500 text-white font-semibold text-sm px-4 py-2.5 rounded-lg shadow-sm">
                <i data-lucide="user-plus" class="w-4 h-4"></i>
                Add contractor
            </button>
        </div>

        <section class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm" aria-label="Contractor search and filters">
            <form method="GET" action="{{ route('contractors.index') }}" class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex flex-col sm:flex-row flex-wrap gap-3 w-full md:w-auto md:flex-1">
                    <label class="relative min-w-0 sm:min-w-[240px] flex-1">
                        <span class="sr-only">Search contractors</span>
                        <input type="search" name="q" value="{{ $search }}" placeholder="Search contractors..." class="w-full border border-slate-300 rounded-lg px-3 py-2 pl-9 text-sm focus:border-blue-500">
                        <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-2.5"></i>
                    </label>
                    <select name="min_rating" class="border border-slate-300 rounded-lg px-3 py-2 text-sm focus:border-blue-500">
                        <option value="">All ratings</option>
                        @foreach ([4.5, 4.0, 3.5] as $rating)
                            <option value="{{ number_format($rating, 1) }}" @selected($minRating === $rating)>★ {{ number_format($rating, 1) }} &amp; above</option>
                        @endforeach
                    </select>
                    <button type="submit" class="bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg px-4 py-2 text-sm font-medium">Filter</button>
                    @if ($search !== '' || $minRating > 0)
                        <a href="{{ route('contractors.index') }}" class="self-center text-sm text-blue-700 hover:underline">Clear filters</a>
                    @endif
                </div>
                <p class="text-sm text-slate-500 flex-shrink-0"><span class="font-semibold text-slate-800">{{ $contractors->count() }}</span> contractors found</p>
            </form>
        </section>

        <section id="contractor-form-container" class="{{ $errors->any() ? '' : 'hidden' }} bg-white border border-slate-200 rounded-xl p-5 sm:p-6 shadow-sm" aria-label="Contractor form">
            <div class="flex items-center justify-between border-b border-slate-200 pb-3 mb-4">
                <h2 id="form-title" class="text-base font-semibold text-slate-800">{{ $editingContractor ? 'Edit contractor' : 'Add contractor' }}</h2>
                <button type="button" id="close-form-btn" class="text-slate-500 hover:text-slate-900 text-sm inline-flex items-center gap-1">
                    <i data-lucide="x" class="w-4 h-4"></i> Close
                </button>
            </div>

            <form id="contractor-form"
                  method="POST"
                  action="{{ $editingContractor ? route('contractors.update', $editingContractor) : route('contractors.store') }}"
                  data-create-url="{{ route('contractors.store') }}"
                  data-update-url="{{ url('/contractors/__ID__') }}"
                  class="space-y-4">
                @csrf
                <input type="hidden" name="_method" id="form-method" value="{{ $editingContractor ? 'PUT' : '' }}">
                <input type="hidden" name="contractor_id" id="form-contractor-id" value="{{ old('contractor_id', $editingContractor?->id) }}">

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label for="input-company-name" class="block text-sm font-medium text-slate-700 mb-1">Company name *</label>
                        <input type="text" name="company_name" id="input-company-name" required maxlength="200" value="{{ old('company_name', $editingContractor?->company_name) }}" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label for="input-registration-no" class="block text-sm font-medium text-slate-700 mb-1">Registration no. *</label>
                        <input type="text" name="registration_no" id="input-registration-no" required maxlength="100" value="{{ old('registration_no', $editingContractor?->registration_no) }}" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label for="input-contact-person" class="block text-sm font-medium text-slate-700 mb-1">Contact person *</label>
                        <input type="text" name="contact_person" id="input-contact-person" required maxlength="150" value="{{ old('contact_person', $editingContractor?->contact_person) }}" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label for="input-email" class="block text-sm font-medium text-slate-700 mb-1">Email *</label>
                        <input type="email" name="email" id="input-email" required maxlength="191" value="{{ old('email', $editingContractor?->email) }}" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label for="input-phone" class="block text-sm font-medium text-slate-700 mb-1">Phone number *</label>
                        <input type="text" name="phone_number" id="input-phone" required maxlength="30" value="{{ old('phone_number', $editingContractor?->phone_number) }}" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label for="input-rating" class="block text-sm font-medium text-slate-700 mb-1">Performance rating (1–5)</label>
                        <input type="number" step="0.1" min="1" max="5" name="performance_rating" id="input-rating" required value="{{ old('performance_rating', $editingContractor?->performance_rating ?? '4.5') }}" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    </div>
                </div>

                <div>
                    <label for="input-address" class="block text-sm font-medium text-slate-700 mb-1">Address</label>
                    <textarea name="address" id="input-address" rows="2" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">{{ old('address', $editingContractor?->address) }}</textarea>
                </div>

                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <button type="submit" id="submit-btn" class="bg-blue-600 hover:bg-blue-500 text-white font-semibold text-sm px-4 py-2.5 rounded-lg">
                        {{ $editingContractor ? 'Update contractor' : 'Save contractor' }}
                    </button>
                    <button type="button" id="cancel-btn" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium text-sm px-4 py-2.5 rounded-lg">Cancel</button>
                </div>
            </form>
        </section>

        <section class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm" aria-label="Contractor directory">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 text-slate-600 text-xs font-semibold uppercase tracking-wide border-b border-slate-200">
                            <th class="py-3 px-4">Company</th>
                            <th class="py-3 px-4">Contact</th>
                            <th class="py-3 px-4">Registration</th>
                            <th class="py-3 px-4">Rating</th>
                            <th class="py-3 px-4 text-center">Projects</th>
                            <th class="py-3 px-4">Since</th>
                            <th class="py-3 px-4 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse ($contractors as $contractor)
                            <tr class="hover:bg-slate-50 transition-colors"
                                data-contractor-id="{{ $contractor->id }}"
                                data-company-name="{{ $contractor->company_name }}"
                                data-registration-no="{{ $contractor->registration_no }}"
                                data-contact-person="{{ $contractor->contact_person }}"
                                data-email="{{ $contractor->email }}"
                                data-phone-number="{{ $contractor->phone_number }}"
                                data-address="{{ $contractor->address }}"
                                data-rating="{{ $contractor->performance_rating }}">
                                <td class="py-3.5 px-4 min-w-52">
                                    <div class="font-semibold text-slate-900">{{ $contractor->company_name }}</div>
                                    <div class="text-xs text-slate-500 mt-0.5">{{ $contractor->address }}</div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-medium text-slate-800">{{ $contractor->contact_person }}</div>
                                    <div class="text-xs text-slate-500">{{ $contractor->email }}</div>
                                    <div class="text-xs text-blue-700">{{ $contractor->phone_number }}</div>
                                </td>
                                <td class="py-3.5 px-4 text-slate-600 whitespace-nowrap">{{ $contractor->registration_no }}</td>
                                <td class="py-3.5 px-4 whitespace-nowrap"><span class="font-semibold text-amber-700">★ {{ number_format((float) $contractor->performance_rating, 1) }}</span></td>
                                <td class="py-3.5 px-4 text-center font-semibold text-slate-700">{{ $contractor->linked_jobs }}</td>
                                <td class="py-3.5 px-4 text-slate-600 whitespace-nowrap">{{ $contractor->created_at->format('M Y') }}</td>
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <a href="{{ route('contractors.index', ['history_id' => $contractor->id]) }}" class="px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-medium">History</a>
                                        <button type="button" onclick="editContractor(this.closest('tr'))" class="px-2.5 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 rounded-lg text-xs font-medium">Edit</button>
                                        <form method="POST" action="{{ route('contractors.destroy', $contractor) }}" onsubmit="return confirm('Delete this contractor?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1.5 bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 rounded-lg text-xs font-medium">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-10 px-4 text-center text-slate-500">No contractors found matching your filters.</td>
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
        const contractorFormContainer = document.getElementById('contractor-form-container');
        const contractorForm = document.getElementById('contractor-form');
        const contractorFormTitle = document.getElementById('form-title');
        const contractorFormMethod = document.getElementById('form-method');
        const contractorIdInput = document.getElementById('form-contractor-id');
        const contractorSubmitButton = document.getElementById('submit-btn');

        function resetContractorForm() {
            contractorForm.reset();
            contractorForm.action = contractorForm.dataset.createUrl;
            contractorFormMethod.value = '';
            contractorIdInput.value = '';
            document.getElementById('input-company-name').value = '';
            document.getElementById('input-registration-no').value = '';
            document.getElementById('input-contact-person').value = '';
            document.getElementById('input-email').value = '';
            document.getElementById('input-phone').value = '';
            document.getElementById('input-rating').value = '4.5';
            document.getElementById('input-address').value = '';
            contractorFormTitle.textContent = 'Add contractor';
            contractorSubmitButton.textContent = 'Save contractor';
        }

        function showContractorForm() {
            contractorFormContainer.classList.remove('hidden');
            contractorFormContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        function hideContractorForm() {
            contractorFormContainer.classList.add('hidden');
            resetContractorForm();
        }

        document.getElementById('open-add-btn').addEventListener('click', () => {
            resetContractorForm();
            showContractorForm();
            document.getElementById('input-company-name').focus();
        });
        document.getElementById('close-form-btn').addEventListener('click', hideContractorForm);
        document.getElementById('cancel-btn').addEventListener('click', hideContractorForm);

        function editContractor(row) {
            resetContractorForm();
            contractorForm.action = contractorForm.dataset.updateUrl.replace('__ID__', encodeURIComponent(row.dataset.contractorId));
            contractorFormMethod.value = 'PUT';
            contractorIdInput.value = row.dataset.contractorId;
            document.getElementById('input-company-name').value = row.dataset.companyName;
            document.getElementById('input-registration-no').value = row.dataset.registrationNo;
            document.getElementById('input-contact-person').value = row.dataset.contactPerson;
            document.getElementById('input-email').value = row.dataset.email;
            document.getElementById('input-phone').value = row.dataset.phoneNumber;
            document.getElementById('input-rating').value = row.dataset.rating;
            document.getElementById('input-address').value = row.dataset.address;
            contractorFormTitle.textContent = 'Edit contractor';
            contractorSubmitButton.textContent = 'Update contractor';
            showContractorForm();
        }

        if (contractorIdInput.value) {
            contractorFormTitle.textContent = 'Edit contractor';
            contractorSubmitButton.textContent = 'Update contractor';
        }
    </script>
@endpush
