<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Screen Share</title>
  <script src="https://unpkg.com/peerjs@1.5.5/dist/peerjs.min.js"></script>
  <link rel="stylesheet" href="screenshare.css">

</head>
<body>
<h1>Sharer</h1>
<p> Viewer Link : http://localhost/customer-app/viewer.php</p>
<video id="localPreview" autoplay playsinline muted></video>
<br>
<button id="startBtn">Start Share</button>
<button id="stopBtn" disabled>Stop Share</button>

<script>
const peer = new Peer(undefined, { host: '0.peerjs.com', port: 443, path: '/' });
let localStream = null;
let calls = {}; // map viewerId => call object
let pollingInterval = null;

peer.on('open', id => {
  document.getElementById('peerId').textContent = id;
  console.log("Sharer ready:", id);
});

// start sharing
async function startShare() {
  try {
    localStream = await navigator.mediaDevices.getDisplayMedia({ video: true, audio: true });
    document.getElementById('localPreview').srcObject = localStream;

    document.getElementById('startBtn').disabled = true;
    document.getElementById('stopBtn').disabled = false;

    // start polling viewers
    pollViewers();
    pollingInterval = setInterval(pollViewers, 2000);
  } catch(e) { console.error(e); }
}

// stop sharing
async function stopShare() {
  if (localStream) {
    localStream.getTracks().forEach(track => track.stop());
    localStream = null;
  }

  Object.values(calls).forEach(call => call.close());
  calls = {};

  clearInterval(pollingInterval);
  pollingInterval = null;

  document.getElementById('startBtn').disabled = false;
  document.getElementById('stopBtn').disabled = true;
}

// fetch viewers and call new ones
async function pollViewers() {
  try {
    const res = await fetch('get_viewer.php');
    const data = await res.json();

    if (data.viewers && data.viewers.length && localStream) {
      data.viewers.forEach(viewerId => {
        if (!calls[viewerId]) { // call only if not already connected
          const call = peer.call(viewerId, localStream);
          calls[viewerId] = call;
          call.on('close', () => {
            delete calls[viewerId];
            console.log('Call closed with', viewerId);
          });
          console.log('Streaming to new viewer:', viewerId);
        }
      });
    }
  } catch(e) {
    console.error(e);
  }
}

document.getElementById('startBtn').addEventListener('click', startShare);
document.getElementById('stopBtn').addEventListener('click', stopShare);
</script>
</body>
</html>
