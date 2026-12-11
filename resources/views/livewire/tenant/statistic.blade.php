<div class="space-y-4">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <x-statistic-card :count="$this->totalMenu" title="Total Menu" icon="utensils-crossed" :datas="[]" />
        <x-statistic-card :count="$this->totalPromosi" title="Total Promosi" icon="percent" :datas="[]" />
    </div>

    <flux:separator />

    <flux:card>
        <flux:chart wire:model="datas" class="grid gap-6">
            <flux:chart.summary class="flex justify-between gap-12">
                <flux:heading size="lg">
                    Statistik Pengunjung
                    <flux:subheading>Data kunjungan harian (30 hari terakhir)</flux:subheading>
                </flux:heading>

                <div class="flex flex-col items-end">
                    <flux:heading size="xl" class="tabular-nums">
                        <flux:chart.summary.value field="hit" />
                    </flux:heading>

                    <flux:text class="tabular-nums">Pengunjung</flux:text>

                    <flux:text class="tabular-nums">
                        Tanggal: <flux:chart.summary.value field="date" :format="['year' => 'numeric', 'month' => 'short', 'day' => 'numeric']" />
                    </flux:text>
                </div>
            </flux:chart.summary>

            <flux:chart.viewport class="aspect-[3/1]">
                <flux:chart.svg>
                    <flux:chart.line field="hit" class="text-sky-500 dark:text-sky-400" />
                    <flux:chart.point field="hit" class="text-sky-300/80 group-hover:text-sky-300 dark:text-sky-500/80 dark:group-hover:text-sky-500" />
                    <flux:chart.area field="hit" class="text-sky-100/80 group-hover:text-sky-100 dark:text-sky-400/30" />

                    <flux:chart.axis axis="x" field="date" >
                        <flux:chart.axis.tick />
                        <flux:chart.axis.line />
                    </flux:chart.axis>

                    <flux:chart.axis axis="y" field="hit">
                        <flux:chart.axis.grid />
                        <flux:chart.axis.tick />
                    </flux:chart.axis>

                    <flux:chart.cursor />
                </flux:chart.svg>

                <flux:chart.tooltip>
                    <flux:chart.tooltip.heading field="date" :format="['year' => 'numeric', 'month' => 'numeric', 'day' => 'numeric']" />
                    <flux:chart.tooltip.value field="hit" label="Visitors" />
                </flux:chart.tooltip>
            </flux:chart.viewport>
        </flux:chart>
    </flux:card>
</div>
