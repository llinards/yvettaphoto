<footer class="{{ $index ? 'footer-index' : '' }}">
  <div class="container">
    <div class="row justify-content-around align-items-center">
      <p class="m-0 footer-text">{{ $site->footer }}</p>
      <div class="d-flex justify-content-center">
        @foreach ($site->links ?? [] as $link)
          <a target="_blank" rel="noopener" href="{{ $link['url'] }}" class="footer-text p-3">{{ $link['label'] }}</a>
        @endforeach
      </div>
    </div>
  </div>
</footer>
<a id="button-up">
  <img src="../img/up-arrow.svg" class="button-icon" alt="">
</a>
