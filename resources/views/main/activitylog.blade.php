<div class="main-content-wrapper body">
    <h1 align="center">Activity Log</h1>
    <div style="overflow-x: auto; margin-top: 20px;">
        <table class="table" style="width: 100%; border-collapse: collapse; color: white;">
            <thead>
                <tr style="background-color: #333; color: white; text-align: left;">
                    <th style="padding: 10px; border: 1px solid #555;">No</th>
                    <th style="padding: 10px; border: 1px solid #555;">User ID</th>
                    <th style="padding: 10px; border: 1px solid #555;">Username</th>
                    <th style="padding: 10px; border: 1px solid #555;">Role</th>
                    <th style="padding: 10px; border: 1px solid #555;">Action</th>
                    <th style="padding: 10px; border: 1px solid #555;">IP Address</th>
                    <th style="padding: 10px; border: 1px solid #555;">Time</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($logs as $index => $log)
                <tr style="background-color: #2a2b38;">
                    <td style="padding: 10px; border: 1px solid #555;">{{ $index + 1 }}</td>
                    <td style="padding: 10px; border: 1px solid #555;">{{ $log->id_user }}</td>
                    <td style="padding: 10px; border: 1px solid #555;">{{ $log->username }}</td>
                    <td style="padding: 10px; border: 1px solid #555;">{{ $log->role }}</td>
                    <td style="padding: 10px; border: 1px solid #555;">{{ $log->action }}</td>
                    <td style="padding: 10px; border: 1px solid #555;">{{ $log->ip_address }}</td>
                    <td style="padding: 10px; border: 1px solid #555;">{{ $log->created_at }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
    // Optional: Auto-collect coordinates if needed for future logs
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
            const coord = position.coords.latitude + "," + position.coords.longitude;
            // Store in session via fetch if you want to use it for implicit logging
            // fetch('/api/set-coordinate', { ... });
        });
    }
</script>
