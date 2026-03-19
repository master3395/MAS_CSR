<script src="https://apis.google.com/js/platform.js?onload=renderOptIn" async defer></script>
<script>
window.renderOptIn = function() {
  if (!window.gapi || !window.gapi.load) return;
  window.gapi.load('surveyoptin', function() {
    if (!window.gapi.surveyoptin || !window.gapi.surveyoptin.render) return;
    window.gapi.surveyoptin.render({$google_optin_payload_json nofilter});
  });
};
</script>

