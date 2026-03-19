<script id="merchantWidgetScript" src="https://www.gstatic.com/shopping/merchant/merchantwidget.js" defer></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  var scriptTag = document.getElementById('merchantWidgetScript');
  if (!scriptTag) return;
  scriptTag.addEventListener('load', function () {
    if (typeof merchantwidget === 'undefined' || !merchantwidget.start) return;
    merchantwidget.start({$google_badge_config_json nofilter});
  });
});
</script>

