<div class="col-lg-6 grid-margin stretch-card">
    <h4 class="card-title">List Account</h4>
    
    <?php if(in_array('Export Import User', session('permissions', []))) { ?>
    <div style="display: flex; gap: 10px; margin-bottom: 15px; align-items: center; flex-wrap: wrap;">
        <a href="/user/export" class="greenbutton" style="text-decoration: none; padding: 8px 16px; display: inline-block;">
            Export Users
        </a>
        <form action="/user/import" method="POST" enctype="multipart/form-data" style="display: flex; gap: 10px; align-items: center; margin: 0;">
            @csrf
            <input type="file" name="file" accept=".xlsx,.xls,.csv" required style="padding: 5px; background: #2a2b2f; color: white; border: 1px solid #444; border-radius: 5px;">
            <button type="submit" class="redbutton" style="padding: 8px 16px;">
                Import Users
            </button>
        </form>
    </div>
    <?php } ?>
    
    <table class="table tdark" border="1" width="100%">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="30%">Username</th>
                <th width="45%">Email</th>
                <th width="10%">Promote</th>
                <th width="10%">Delete</th>
            </tr>
        </thead>
        <tbody id="userBody">
        </tbody>
    </table>
</div>
<div class="text-center mt-4">
    <div id="userPaginate"></div>
</div>
