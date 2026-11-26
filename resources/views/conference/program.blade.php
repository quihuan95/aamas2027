@extends('layouts.app')

@section('title', $title.' - ICDSAIA 2026')

@section('content')
  <section class="bg-white py-12" x-data="{ activeSheet: 0 }">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
          <h1 class="text-4xl font-bold text-gray-900 mb-3">{{ $title }}</h1>
          <p class="text-lg text-gray-600">ICDSAIA 2026 · December 9–10, 2026 · Hanoi, Vietnam</p>
        </div>
        <a href="{{ route('conference.program.download') }}"
          class="inline-flex items-center justify-center gap-2 rounded-lg border border-primary px-4 py-2.5 text-sm font-semibold text-primary transition-colors hover:bg-primary hover:text-white">
          <span class="material-symbols-outlined text-lg">download</span>
          Download Excel program
        </a>
      </div>

      @if (count($sheets) > 1)
        <div class="mb-8 flex gap-2 overflow-x-auto border-b border-gray-200 pb-3" role="tablist" aria-label="Conference program days">
          @foreach ($sheets as $index => $sheet)
            <button type="button" @click="activeSheet = {{ $index }}"
              :class="activeSheet === {{ $index }} ? 'bg-primary text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
              class="shrink-0 rounded-lg px-4 py-2 text-sm font-semibold transition-colors" role="tab" :aria-selected="activeSheet === {{ $index }}">
              {{ $sheet['label'] }}
            </button>
          @endforeach
        </div>
      @endif

      @foreach ($sheets as $sheetIndex => $sheet)
        <div @if (count($sheets) > 1) x-show="activeSheet === {{ $sheetIndex }}" x-cloak role="tabpanel" @endif>
          <div class="overflow-hidden rounded-xl border border-gray-200 shadow-sm">
            <div class="overflow-x-auto">
              <table class="w-full min-w-[900px] table-fixed border-collapse text-sm">
                <colgroup>
                  <col class="w-36">
                  @if ($sheet['column_count'] >= 5)
                    <col class="w-24">
                  @endif
                  <col>
                  @if ($sheet['column_count'] >= 6)
                    <col class="w-52">
                  @endif
                </colgroup>
                <tbody class="divide-y divide-gray-200 [&_td]:align-top [&_th]:align-top">
                  @foreach ($sheet['rows'] as $row)
                    @if ($row['kind'] === 'section')
                      <tr class="bg-primary/5">
                        <td colspan="{{ $sheet['column_count'] - 2 }}" class="px-4 py-4">
                          <div class="flex flex-col gap-1 md:flex-row md:items-start md:justify-between">
                            <h2 class="text-lg font-bold text-gray-900 whitespace-pre-line">{{ $row['values'][0] }}</h2>
                            @if (!empty($row['values'][3]))
                              <span class="text-sm font-medium text-primary whitespace-pre-line">{{ $row['values'][3] }}</span>
                            @endif
                          </div>
                        </td>
                      </tr>
                    @elseif ($row['kind'] === 'date')
                      <tr class="bg-gray-900 text-white">
                        <td colspan="{{ $sheet['column_count'] - 2 }}" class="px-4 py-3 text-base font-bold">{{ $row['values'][0] }}</td>
                      </tr>
                    @elseif ($row['kind'] === 'header')
                      <tr class="bg-gray-100 text-gray-900">
                        <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wide">From–To</th>
                        @foreach (array_slice($row['values'], 3) as $columnIndex => $value)
                          <th
                            class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wide {{ $columnIndex === 0 && $sheet['column_count'] >= 5 ? 'whitespace-nowrap' : '' }}">
                            {{ $value }}</th>
                        @endforeach
                      </tr>
                    @elseif ($row['kind'] === 'meta')
                      <tr class="bg-white">
                        <td colspan="{{ $sheet['column_count'] - 2 }}" class="px-4 py-2 font-medium text-gray-600 whitespace-pre-line">{{ $row['values'][0] }}</td>
                      </tr>
                    @elseif ($row['kind'] === 'note')
                      <tr class="bg-amber-50">
                        <td colspan="{{ $sheet['column_count'] - 2 }}" class="px-4 py-3 font-medium text-gray-800 whitespace-pre-line">{{ $row['values'][3] }}</td>
                      </tr>
                    @else
                      <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-600 whitespace-nowrap">
                          {{ $row['values'][0] }}@if (!empty($row['values'][1]))
                            –{{ $row['values'][1] }}
                          @endif
                        </td>
                        @foreach (array_slice($row['values'], 3) as $columnIndex => $value)
                          <td
                            class="px-4 py-3 text-gray-600 whitespace-pre-line {{ $columnIndex === 0 && $sheet['column_count'] >= 5 ? 'whitespace-nowrap' : '' }} {{ $columnIndex === 1 ? 'font-medium text-gray-900' : '' }}">{{ $value }}</td>
                        @endforeach
                      </tr>
                    @endif
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </section>
@endsection
