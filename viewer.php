<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Viewer</title>
  <script src="https://unpkg.com/peerjs@1.5.5/dist/peerjs.min.js"></script>
  <link rel="stylesheet" href="viewer.css">

</head>
<body>
<h1>Viewer</h1>

<video id="remoteVideo" autoplay playsinline controls muted></video>

<script>
const peer = new Peer(undefined, { host: '0.peerjs.com', port: 443, path: '/' });
let currentCall = null;

peer.on('open', async id => {
  document.getElementById('myPeerId').textContent = id;
  console.log("Viewer ready:", id);

  await fetch('register_viewer.php', {
    method: 'POST',
    headers: {'Content-Type':'application/x-www-form-urlencoded'},
    body: 'peerId=' + encodeURIComponent(id)
  });
});

peer.on('call', call => {
  currentCall = call;
  call.answer(); // viewer receives stream only
  call.on('stream', stream => {
    document.getElementById('remoteVideo').srcObject = stream;
  });
  call.on('close', () => { currentCall = null; });
});
</script>
</body>
</html>
