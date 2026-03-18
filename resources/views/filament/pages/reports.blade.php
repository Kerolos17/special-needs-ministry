<x-filament-panels::page>
    <form wire:submit.prevent="$refresh">
        {{ $this->form }}

        <div class="mt-4">
            <x-filament::button type="submit">
                Generate Report
            </x-filament::button>
        </div>
    </form>

    @php
        $data = $this->getReportData();
    @endphp

    <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">
        <x-filament::section>
            <div class="text-center">
                <div class="text-3xl font-bold text-primary-600">{{ $data['total_beneficiaries'] }}</div>
                <div class="text-sm text-gray-500 mt-1">Active Beneficiaries</div>
            </div>
        </x-filament::section>

        <x-filament::section>
            <div class="text-center">
                <div class="text-3xl font-bold text-info-600">{{ $data['total_visits'] }}</div>
                <div class="text-sm text-gray-500 mt-1">Total Visits (Period)</div>
            </div>
        </x-filament::section>

        <x-filament::section>
            <div class="text-center">
                <div class="text-3xl font-bold text-danger-600">{{ $data['open_cases'] }}</div>
                <div class="text-sm text-gray-500 mt-1">Open Cases</div>
            </div>
        </x-filament::section>

        <x-filament::section>
            <div class="text-center">
                <div class="text-3xl font-bold text-success-600">{{ $data['resolved_cases'] }}</div>
                <div class="text-sm text-gray-500 mt-1">Resolved Cases (Period)</div>
            </div>
        </x-filament::section>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
        <x-filament::section heading="Visits by Type">
            <div class="space-y-3">
                @forelse($data['visits_by_type'] as $type => $count)
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300 capitalize">{{ str_replace('_', ' ', $type) }}</span>
                        <div class="flex items-center gap-2">
                            <div class="w-32 bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                <div class="bg-primary-600 h-2 rounded-full" style="width: {{ $data['total_visits'] > 0 ? ($count / $data['total_visits'] * 100) : 0 }}%"></div>
                            </div>
                            <span class="text-sm font-bold text-gray-900 dark:text-gray-100">{{ $count }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">No visits in this period</p>
                @endforelse
            </div>
        </x-filament::section>

        <x-filament::section heading="Visits by Volunteer">
            <div class="space-y-3">
                @forelse($data['visits_by_volunteer'] as $volunteer => $count)
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ $volunteer }}</span>
                        <div class="flex items-center gap-2">
                            <div class="w-32 bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                <div class="bg-success-600 h-2 rounded-full" style="width: {{ $data['total_visits'] > 0 ? ($count / $data['total_visits'] * 100) : 0 }}%"></div>
                            </div>
                            <span class="text-sm font-bold text-gray-900 dark:text-gray-100">{{ $count }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">No visits in this period</p>
                @endforelse
            </div>
        </x-filament::section>

        <x-filament::section heading="Beneficiaries by Area">
            <div class="space-y-3">
                @php $maxArea = max($data['beneficiaries_by_area'] ?: [1]); @endphp
                @forelse($data['beneficiaries_by_area'] as $area => $count)
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ $area ?: 'Unknown' }}</span>
                        <div class="flex items-center gap-2">
                            <div class="w-32 bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                <div class="bg-warning-600 h-2 rounded-full" style="width: {{ ($count / $maxArea * 100) }}%"></div>
                            </div>
                            <span class="text-sm font-bold text-gray-900 dark:text-gray-100">{{ $count }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">No data available</p>
                @endforelse
            </div>
        </x-filament::section>

        <x-filament::section heading="Beneficiaries by Disability Type">
            <div class="space-y-3">
                @php $maxDisability = max($data['beneficiaries_by_disability'] ?: [1]); @endphp
                @forelse($data['beneficiaries_by_disability'] as $type => $count)
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ $type ?: 'Unknown' }}</span>
                        <div class="flex items-center gap-2">
                            <div class="w-32 bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                <div class="bg-danger-600 h-2 rounded-full" style="width: {{ ($count / $maxDisability * 100) }}%"></div>
                            </div>
                            <span class="text-sm font-bold text-gray-900 dark:text-gray-100">{{ $count }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">No data available</p>
                @endforelse
            </div>
        </x-filament::section>
    </div>

    <div class="mt-6">
        <x-filament::section heading="Additional Statistics">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div class="text-center p-4 bg-gray-50 dark:bg-gray-800 rounded-lg">
                    <div class="text-2xl font-bold text-warning-600">{{ $data['visits_needing_followup'] }}</div>
                    <div class="text-sm text-gray-500 mt-1">Visits Needing Follow-up</div>
                </div>
                <div class="text-center p-4 bg-gray-50 dark:bg-gray-800 rounded-lg">
                    <div class="text-2xl font-bold text-info-600">
                        {{ $data['total_beneficiaries'] > 0 ? round($data['total_visits'] / $data['total_beneficiaries'], 1) : 0 }}
                    </div>
                    <div class="text-sm text-gray-500 mt-1">Avg Visits per Beneficiary</div>
                </div>
                <div class="text-center p-4 bg-gray-50 dark:bg-gray-800 rounded-lg">
                    <div class="text-2xl font-bold text-success-600">
                        {{ $data['open_cases'] + $data['resolved_cases'] > 0 ? round($data['resolved_cases'] / ($data['open_cases'] + $data['resolved_cases']) * 100) : 0 }}%
                    </div>
                    <div class="text-sm text-gray-500 mt-1">Case Resolution Rate</div>
                </div>
            </div>
        </x-filament::section>
    </div>
</x-filament-panels::page>
