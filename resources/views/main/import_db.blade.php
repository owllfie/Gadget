<div class="main-content-wrapper body">
    <div class="card" style="max-width: 500px; margin: 50px auto;">
        <h2 align="center">Import Database</h2>
        <p align="center" style="color:red; margin-bottom:20px;">WARNING: This will overwrite existing data!</p>
        
        <form action="/database/import" method="POST" enctype="multipart/form-data">
            @csrf
            <div style="margin-bottom: 20px;">
                <label for="sql_file">Choose .sql File</label>
                <input type="file" name="sql_file" id="sql_file" required accept=".sql">
            </div>
            
            <button type="submit" class="greenbutton" style="width: 100%;">Import Database</button>
        </form>
    </div>
</div>
