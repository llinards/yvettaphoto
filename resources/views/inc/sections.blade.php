@foreach ($sections as $section)
  <div class="row">
    <div class="col cv-content">
      @if ($section->type === App\Enums\SectionType::ReadMore)
        <div class="submit-btn pt-0 text-center mb-3">
          <button class="btn" type="button" data-toggle="collapse" data-target="#section-{{ $section->id }}"
                  aria-expanded="false" aria-controls="section-{{ $section->id }}">{{ $section->label }}</button>
        </div>
      @endif
      <div @class(['collapse' => $section->type === App\Enums\SectionType::ReadMore]) id="section-{{ $section->id }}">
        @if ($section->cover)
          <div class="main-text-img text-center mb-5">
            <x-photo :photo="$section->cover" sizes="350px" class="img-fluid" style="max-width: 350px"/>
          </div>
        @endif
        @if ($section->body)
          <div class="lead main-text mb-3">{!! $section->body !!}</div>
        @endif
        @if ($section->body_lv)
          @if ($section->body)<hr>@endif
          <div class="lead main-text mb-3" lang="lv">{!! $section->body_lv !!}</div>
        @endif
      </div>
    </div>
  </div>
@endforeach
