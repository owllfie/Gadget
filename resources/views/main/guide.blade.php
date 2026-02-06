<div class="main-content-wrapper body">
    <h1 align="center">User Guide</h1>

    <div style="max-width: 800px; margin: 0 auto; color: #ddd;">
        
        <div class="guide-section" style="background: #2a2b38; padding: 20px; border-radius: 10px; margin-bottom: 20px; border: 1px solid #444;">
            <h2 style="color: #4CAF50; border-bottom: 1px solid #555; padding-bottom: 10px;">Product Management</h2>
            <p><strong>Viewing Products:</strong> Go to the "Product" page to see all available items.</p>
            <p><strong>Comparion:</strong> Select up to 2 products by checking the box on their cards, then click the floating "Compare Now" button to see them side-by-side.</p>
            <p><strong>Buying:</strong> Click "Add to Cart" to shop, or "Detail" -> "Buy Now" for instant purchase.</p>
        </div>

        @if(session('role')=='3' || session('role')=='4' || session('role')=='5')
        <div class="guide-section" style="background: #2a2b38; padding: 20px; border-radius: 10px; margin-bottom: 20px; border: 1px solid #444;">
            <h2 style="color: #4CAF50; border-bottom: 1px solid #555; padding-bottom: 10px;">Reports & Analytics</h2>
            <p><strong>Sale Report:</strong> View detailed transaction history.</p>
            <p><strong>Time Report:</strong> Access visual charts (Bar, Line, Pie) to analyze sales trends over Months, Years, or All Time.</p>
        </div>
        @endif

        @if(session('role')=='5')
        <div class="guide-section" style="background: #2a2b38; padding: 20px; border-radius: 10px; margin-bottom: 20px; border: 1px solid #444;">
            <h2 style="color: #4CAF50; border-bottom: 1px solid #555; padding-bottom: 10px;">User Management</h2>
            <p><strong>Manage Access:</strong>Control what features each role (Admin, Manager, Customer, etc.) can access.</p>
            <p><strong>User List:</strong> View and manage registered accounts. Supports Export/Import for backup.</p>
        </div>
        @endif

        <div class="guide-section" style="background: #2a2b38; padding: 20px; border-radius: 10px; margin-bottom: 20px; border: 1px solid #444;">
            <h2 style="color: #4CAF50; border-bottom: 1px solid #555; padding-bottom: 10px;">Transactions</h2>
            <p><strong>My Transactions:</strong> Check your purchase history and status (Pending, Sent, Completed).</p>
            <p><strong>Orders (Seller):</strong> Approve incoming orders effectively.</p>
        </div>

    </div>
</div>
