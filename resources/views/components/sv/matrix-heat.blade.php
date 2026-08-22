@props([
    'matrix' => 'summary.matrix',
    'color' => "'#465fff'",
])
{{-- Matriz de calor: quanto mais escuro, mais respostas naquela combinação.
     Espelha survey/react sv/MatrixHeat.tsx. --}}
<div x-data="{
        get data() { return {{ $matrix }}; },
        get rgb() {
            const clean = String({{ $color }}).replace('#', '');
            const full = clean.length === 3 ? clean.split('').map((c) => c + c).join('') : clean;
            return [parseInt(full.slice(0, 2), 16), parseInt(full.slice(2, 4), 16), parseInt(full.slice(4, 6), 16)];
        },
        cellOf(row, column) {
            return this.data.cells.find((c) => c.row === row && c.column === column) || { count: 0, percent: 0 };
        },
        intensity(row, column) {
            return this.data.max ? this.cellOf(row, column).count / this.data.max : 0;
        },
    }">
    <template x-if="data.total === 0">
        <p class="text-sm text-muted" x-text="$t('results.noAnswers')"></p>
    </template>

    <template x-if="data.total > 0">
        <div class="-mx-1 overflow-x-auto px-1">
            <table class="w-full min-w-[34rem] border-collapse text-sm">
                <thead>
                    <tr>
                        <th class="w-1/3 px-2 pb-2 text-left text-xs font-medium text-muted" x-text="$t('results.matrixRow')"></th>
                        <template x-for="column in data.columns" :key="column">
                            <th class="px-2 pb-2 text-center text-xs font-medium text-muted" x-text="column"></th>
                        </template>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="row in data.rows" :key="row">
                        <tr>
                            <th scope="row" class="py-1.5 pr-3 text-left text-sm font-medium text-body">
                                <span class="block max-w-[14rem] truncate" :title="row" x-text="row"></span>
                            </th>
                            <template x-for="column in data.columns" :key="column">
                                <td class="p-1">
                                    <div class="flex h-12 flex-col items-center justify-center rounded-lg text-xs font-semibold"
                                        :class="intensity(row, column) > 0.55 ? 'text-white' : 'text-body'"
                                        :style="`background-color: rgba(${rgb[0]}, ${rgb[1]}, ${rgb[2]}, ${0.08 + intensity(row, column) * 0.85})`"
                                        :title="`${row} — ${column}: ${cellOf(row, column).count} (${cellOf(row, column).percent}%)`">
                                        <span x-text="cellOf(row, column).count"></span>
                                        <span class="text-[10px] font-normal"
                                            :class="intensity(row, column) > 0.55 ? 'text-white/80' : 'text-muted'"
                                            x-text="cellOf(row, column).percent + '%'"></span>
                                    </div>
                                </td>
                            </template>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </template>
</div>
