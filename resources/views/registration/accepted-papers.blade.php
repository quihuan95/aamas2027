@php
    $vi = $lang === 'vi';
    $draft = $saved->get(4, []);
    $author = old('author', $draft['author'] ?? ($papers->isNotEmpty() || !empty($saved->get(3, [])['author'])));
    $pricing = \App\Support\RegistrationPricing::settings();
    $extraPrice = $pricing['extra'];
    $showUpgrade = $pricing['main_policy'] === 'B'
        && !\App\Support\RegistrationPricing::eligibleForMainPaper($saved->get(3, [])['category'] ?? '', $pricing);
@endphp
<label class="consent-row">
    <input type="hidden" name="author" value="0">
    <input type="checkbox" role="switch" class="delegate-switch" name="author" value="1" data-paper-author @checked($author)>
    <span>{{ $vi ? 'Tôi là tác giả bài được nhận' : 'I am an author of an accepted paper' }}</span>
</label>
<fieldset data-paper-fields>
    <p>{{ $vi ? 'Mỗi đăng ký giữ chỗ tối đa 2 bài.' : 'Each registration covers up to 2 papers.' }}</p>
    <div class="paper-table-scroll"><table class="coverage-table">
        <thead><tr>
            @foreach(['Paper ID', $vi ? 'Tên bài' : 'Title', 'Track', $vi ? 'Giữ chỗ' : 'Cover', $vi ? 'Người trình bày' : 'Presenter'] as $heading)
                <th scope="col">{{ $heading }}</th>
            @endforeach
        </tr></thead>
        <tbody>
        @forelse($papers as $paper)
            @php($locked = $paper->registered_by_email && $paper->registered_by_email !== session('delegate_email'))
            <tr class="coverage-paper">
                <th scope="row">{{ $paper->paper_id }}</th>
                <td class="coverage-title">{{ $paper->title }}
                    @if(\App\Support\PaperCoverage::isRequired($paper))
                        <small class="coverage-owner">{{ $vi ? 'Bắt buộc có người giữ chỗ' : 'Coverage required' }}</small>
                    @endif
                </td>
                <td><span class="coverage-label" aria-hidden="true">Track</span>{{ Str::headline($paper->track) }}</td>
                <td><span class="coverage-label" aria-hidden="true">{{ $vi ? 'Giữ chỗ' : 'Cover' }}</span><input type="checkbox" role="switch" class="delegate-switch" name="selected[]" data-upgrade="{{ $showUpgrade && \App\Support\PaperCoverage::isMainTrack($paper) ? 1 : 0 }}" aria-label="{{ $vi ? 'Giữ chỗ' : 'Cover' }} {{ $paper->paper_id }}" value="{{ $paper->paper_id }}" @disabled($locked) @checked(!$locked && in_array($paper->paper_id,old('selected',$draft['selected'] ?? [])))>
                    @if($locked)
                        @php($owner = $paper->owner_name ?: ($vi ? 'đồng tác giả' : 'a co-author'))
                        <small class="coverage-owner">
                            @if(\App\Support\PaperCoverage::isConfirmed($paper))
                                {{ $vi ? "Đã được $owner đăng ký" : "Registered by $owner" }}
                            @else
                                {{ $vi ? "$owner đang giữ chỗ, chờ thanh toán" : "Held by $owner, awaiting payment" }}
                            @endif
                        </small>
                    @endif
                </td>
                <td><span class="coverage-label" aria-hidden="true">{{ $vi ? 'Người trình bày' : 'Presenter' }}</span>@unless($locked)<input aria-label="{{ $vi ? 'Người trình bày' : 'Presenter' }} · {{ $paper->paper_id }}" name="paper_presenters[{{ $paper->paper_id }}]" maxlength="255" value="{{ $draft['paper_presenters'][$paper->paper_id] ?? '' }}">@else — @endunless</td>
            </tr>
        @empty
            <tr><td colspan="5">{{ $vi ? 'Chưa có bài liên kết với email đã xác thực.' : 'No papers are linked to your verified email.' }}</td></tr>
        @endforelse
        </tbody>
    </table></div>
    @if($showUpgrade)<p hidden role="status" data-paper-upgrade>{{ __('Upgrade to Regular, or ask a co-author to cover this paper.') }}</p>@endif
    <details @if($papers->isEmpty() || session()->has('paper_matches') || $errors->has('lookup')) open @endif>
        <summary>{{ $vi ? 'Email không khớp với bài báo?' : 'Submission email does not match?' }}</summary>
        @include('registration.paper-lookup')
    </details>
    @foreach($draft['paper_reviews'] ?? [] as $paperId=>$status)
        <p>{{ $paperId }} · {{ $status === 'approved' ? ($vi ? 'Đã xác minh' : 'Approved') : ($vi ? 'Yêu cầu bị từ chối' : 'Review declined') }}</p>
    @endforeach
    <p class="coverage-fee"><strong>Extra Paper Registration</strong><span><output data-extra-count>{{ $draft['extra_paper'] ?? 0 }}</output> × {{ is_numeric($extraPrice) ? number_format($extraPrice, 2).' USD' : ($vi ? 'Đơn giá chờ BTC duyệt' : 'Unit price pending approval') }}</span></p>
</fieldset>
