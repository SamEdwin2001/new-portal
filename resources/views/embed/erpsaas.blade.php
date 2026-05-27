@include('layouts.admin.header')

<div class="container-fluid p-0" style="min-height:70vh">
  <div class="d-none d-md-block" style="aspect-ratio:16/9;">
    <iframe id="erpsaasFrame" src="{{ $url }}" title="ERP SaaS"
            loading="lazy" style="border:0;width:100%;height:100%;"
            allow="clipboard-write; fullscreen; payment" referrerpolicy="no-referrer"></iframe>
  </div>
  <div class="d-block d-md-none" style="height: calc(100vh - 140px);">
    <iframe id="erpsaasFrameMobile" src="{{ $url }}" title="ERP SaaS"
            loading="lazy" style="border:0;width:100%;height:100%;"
            allow="clipboard-write; fullscreen; payment" referrerpolicy="no-referrer"></iframe>
  </div>

  <div id="iframeFallback" class="text-center py-4" style="display:none;">
    <p>We couldn’t display this page inside the dashboard.</p>
    <a class="btn btn-primary" href="{{ $url }}" target="_blank" rel="noopener">Open in new tab</a>
  </div>
</div>

<script>
(function () {
  const iframe = document.getElementById('erpsaasFrame') || document.getElementById('erpsaasFrameMobile');
  let loaded = false;
  if (iframe) {
    iframe.addEventListener('load', () => { loaded = true; });
    setTimeout(() => { if (!loaded) document.getElementById('iframeFallback').style.display = 'block'; }, 3000);
  }
})();
</script>

@include('layouts.admin.footer')
