<div class="main-content-wrapper">
    <div class="header">
        <h1>Manage Access</h1>
    </div>
    
    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="access-container">
        <form action="/manageaccess/update" method="POST">
            @csrf
            <div class="table-responsive">
                <table class="access-table">
                    <thead>
                        <tr>
                            <th class="feature-col">Feature / Role</th>
                            @foreach($roles as $roleId => $roleName)
                                <th class="role-col">
                                    <div class="role-header">
                                        {{ $roleName }}
                                    </div>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($features as $feature)
                            <tr>
                                <td class="feature-name">{{ $feature }}</td>
                                @foreach($roles as $roleId => $roleName)
                                    <td>
                                        <label class="checkbox-container">
                                            <input type="checkbox" 
                                                   name="permissions[{{ $roleId }}][{{ $feature }}]" 
                                                   value="1"
                                                   {{ isset($permissions[$roleId][$feature]) ? 'checked' : '' }}>
                                            <span class="checkmark"></span>
                                        </label>
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="greenbutton">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<style>
    /* Scoped styles for Access Page to interact nicely with general.css */
    
    .access-container {
        background-color: #1a1a1a;
        border: 1px solid #333;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
        margin-top: 20px;
    }

    .alert-success {
        background-color: rgba(40, 167, 69, 0.2);
        color: #28a745;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
        border: 1px solid #28a745;
        text-align: center;
    }

    .table-responsive {
        overflow-x: auto;
        border-radius: 8px;
    }

    .access-table {
        width: 100%;
        border-collapse: collapse;
        color: #fff;
        background-color: transparent !important; /* Override general.css if needed */
        margin-top: 0 !important;
    }

    .access-table th {
        background-color: #0f0b36;
        padding: 15px;
        text-align: center;
        border-bottom: 2px solid #444;
        font-size: 1.1em;
        letter-spacing: 0.5px;
    }

    .access-table .feature-col {
        text-align: left;
        width: 20%;
        background-color: #0f0b36;
        position: sticky;
        left: 0;
        z-index: 10;
        border-right: 1px solid #333;
    }

    .access-table td {
        padding: 12px;
        border-bottom: 1px solid #333;
        vertical-align: middle;
    }

    .feature-name {
        font-weight: bold;
        color: #e0e0e0;
        background-color: #1a1a1a; /* Keep sticky column opaque */
        position: sticky;
        left: 0;
        text-align: left !important;
        border-right: 1px solid #333;
    }

    .access-table tr:hover td {
        background-color: #252525;
    }
    
    /* Ensure sticky column hover background matches */
    .access-table tr:hover .feature-name {
        background-color: #252525;
    }

    .role-header {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 5px;
    }

    .role-icon {
        font-size: 1.2em;
        opacity: 0.7;
    }

    /* Custom Checkbox Styling */
    .checkbox-container {
        display: inline-block;
        position: relative;
        padding-left: 35px;
        margin-bottom: 12px;
        cursor: pointer;
        font-size: 22px;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
        height: 25px;
        width: 25px; /* Added width to allow centering */
        margin: 0 auto; /* Center in cell */
    }

    /* Hide the browser's default checkbox */
    .checkbox-container input {
        position: absolute;
        opacity: 0;
        cursor: pointer;
        height: 0;
        width: 0;
    }

    /* Create a custom checkbox */
    .checkmark {
        position: absolute;
        top: 0;
        left: 0;
        height: 25px;
        width: 25px;
        background-color: #444;
        border-radius: 4px;
        transition: all 0.2s ease;
    }

    /* On mouse-over, add a grey background color */
    .checkbox-container:hover input ~ .checkmark {
        background-color: #555;
    }

    /* When the checkbox is checked, add a blue background */
    .checkbox-container input:checked ~ .checkmark {
        background-color: #2196F3;
    }

    /* Create the checkmark/indicator (hidden when not checked) */
    .checkmark:after {
        content: "";
        position: absolute;
        display: none;
    }

    /* Show the checkmark when checked */
    .checkbox-container input:checked ~ .checkmark:after {
        display: block;
    }

    /* Style the checkmark/indicator */
    .checkbox-container .checkmark:after {
        left: 9px;
        top: 5px;
        width: 5px;
        height: 10px;
        border: solid white;
        border-width: 0 3px 3px 0;
        -webkit-transform: rotate(45deg);
        -ms-transform: rotate(45deg);
        transform: rotate(45deg);
    }

    .form-actions {
        margin-top: 30px;
        text-align: right;
        border-top: 1px solid #333;
        padding-top: 20px;
    }

    .greenbutton {
        padding: 12px 30px;
        font-size: 16px;
        border-radius: 30px;
        background: linear-gradient(135deg, #28a745 0%, #218838 100%);
        box-shadow: 0 4px 6px rgba(0,0,0,0.2);
        transition: transform 0.2s, box-shadow 0.2s;
    }
    
    .greenbutton:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 8px rgba(0,0,0,0.3);
    }
</style>
