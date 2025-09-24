<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Queue Ticket</title>
  <style>
    body { font-family: Arial, sans-serif; padding: 10px; }
    .ticket { width: 300px; border: 1px dashed #000; padding: 15px; text-align: center; }
    .queue { font-size: 40px; font-weight: bold; margin: 10px 0; }
    .small { font-size: 12px; }
  </style>
</head>
<body>
  <div class="ticket">
    <div class="small">Outpatient Department</div>
    <div class="queue">{{ $preListing->queue_number }}</div>
    <div class="small">Name: {{ $preListing->name }}</div>
    <div class="small">Date: {{ $preListing->updated_at->format('Y-m-d H:i') }}</div>
    <div class="small">Please wait for your number to be called.</div>
  </div>
</body>
</html>
