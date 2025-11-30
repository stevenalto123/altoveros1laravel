<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="shortcut icon" href="{{ asset('favicon-16x16.png') }}" type="image/png">


    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
            padding: 40px 0;
            background: #f8f9fa;
        }

        .container {
            max-width: 1400px;
        }

        .back-container {
            margin-bottom: 20px;
            text-align: left;
        }

        .btn-back {
            background: linear-gradient(135deg, #ffffff, #f8f9fa);
            color: #667eea;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 600;
            border: 2px solid #667eea;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.2);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }

        .btn-back:hover {
            transform: translateY(-2px);
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border-color: #667eea;
            box-shadow: 0 6px 16px rgba(102, 126, 234, 0.3);
        }

        .btn-back i {
            margin-right: 8px;
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        }

        .stat-card .icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 12px;
            color: white;
        }

        .stat-card.primary .icon {
            background: linear-gradient(135deg, #667eea, #764ba2);
        }

        .stat-card.success .icon {
            background: linear-gradient(135deg, #11998e, #38ef7d);
        }

        .stat-card.info .icon {
            background: linear-gradient(135deg, #4facfe, #00f2fe);
        }

        .stat-card h3 {
            font-size: 2rem;
            font-weight: 700;
            color: #2d3748;
        }

        .stat-card p {
            color: #718096;
            font-size: 0.9rem;
        }

        .main-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .card-header {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 32px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-header h4 {
            margin: 0;
            font-size: 1.75rem;
            font-weight: 700;
        }

        .btn-add-new {
            background: linear-gradient(135deg, #ffffff, #f8f9fa);
            color: #667eea;
            padding: 14px 32px;
            border-radius: 16px;
            font-weight: 600;
            border: 2px solid #667eea;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.2);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }

        .btn-add-new:hover {
            transform: translateY(-3px);
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border-color: #667eea;
            box-shadow: 0 6px 16px rgba(102, 126, 234, 0.3);
        }

        .btn-add-new i {
            margin-right: 8px;
        }

        .card-body {
            padding: 40px;
        }

        .search-container {
            position: relative;
            margin-bottom: 30px;
        }

        .search-container i {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #a0aec0;
        }

        #searchInput {
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 16px 20px 16px 50px;
            transition: all 0.3s;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        #searchInput:focus {
            border-color: #667eea;
            outline: none;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }

        .alert {
            border-radius: 12px;
            border: none;
            padding: 16px 20px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .alert-success {
            background: linear-gradient(135deg, #11998e, #38ef7d);
            color: white;
        }

        .alert-danger {
            background: linear-gradient(135deg, #eb3349, #f45c43);
            color: white;
        }

        .alert .btn-close {
            filter: brightness(0) invert(1);
        }

        .table-responsive {
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }

        .table thead th {
            background: linear-gradient(135deg, #f7fafc, #edf2f7);
            color: #2d3748;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.75rem;
            padding: 20px 16px;
            border: none;
        }

        .table tbody td {
            padding: 20px 16px;
            border-bottom: 1px solid #f7fafc;
            color: #4a5568;
        }

        .table-hover tbody tr:hover {
            background: rgba(102, 126, 234, 0.05);
        }

        .badge {
            padding: 6px 12px;
            border-radius: 6px;
            font-weight: 600;
        }

        .row-badge {
            display: inline-block;
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border-radius: 8px;
            text-align: center;
            line-height: 32px;
            font-weight: 700;
        }

        .btn {
            border-radius: 12px;
            font-weight: 600;
            padding: 12px 24px;
            border: none;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 16px rgba(102, 126, 234, 0.4);
            background: linear-gradient(135deg, #5a67d8, #6b46c1);
        }

        .btn-danger {
            background: linear-gradient(135deg, #eb3349, #f45c43);
            color: white;
            box-shadow: 0 4px 12px rgba(235, 51, 73, 0.3);
        }

        .btn-danger:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 16px rgba(235, 51, 73, 0.4);
            background: linear-gradient(135deg, #d53f8c, #e53e3e);
        }

        .action-btns {
            display: flex;
            gap: 12px;
            justify-content: center;
        }

        .action-btns .btn {
            padding: 10px 18px;
            font-size: 0.875rem;
        }

        .action-btns .btn i {
            margin-right: 6px;
        }

        .empty-state {
            text-align: center;
            padding: 80px 20px;
        }

        .empty-state .icon {
            width: 100px;
            height: 100px;
            margin: 0 auto 20px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
        }

        @media (max-width: 992px) {
            .card-header {
                flex-direction: column;
                gap: 20px;
            }
            
            .action-btns {
                flex-direction: column;
                gap: 8px;
            }
        }
        
 @keyframes fadeSlideUp {
    0% { opacity: 0; transform: translateY(20px); }
    100% { opacity: 1; transform: translateY(0); }
}

.container,
.stat-card,
.main-card,
#studentsTable tbody tr {
    opacity: 0;
    animation: fadeSlideUp 0.6s ease-out forwards;
}

.stat-card:nth-child(1) { animation-delay: 0.1s; }
.stat-card:nth-child(2) { animation-delay: 0.2s; }
.stat-card:nth-child(3) { animation-delay: 0.3s; }

#studentsTable tbody tr:nth-child(n) {
    animation-delay: calc(0.05s * var(--row-index));
}

    </style>
</head>
<body>
    <div class="container">
        <div class="back-container">
            <a href="/" class="btn-back"><i class="fas fa-arrow-left"></i>Back</a>
        </div>

        <div class="stats-container">
            <div class="stat-card primary">
                <div class="icon"><i class="fas fa-users"></i></div>
                <h3 id="totalStudents">0</h3>
                <p>Total Students</p>
            </div>
            <div class="stat-card success">
                <div class="icon"><i class="fas fa-user-check"></i></div>
                <h3 id="activeStudents">0</h3>
                <p>Active Records</p>
            </div>
            <div class="stat-card info">
                <div class="icon"><i class="fas fa-calendar-alt"></i></div>
                <h3 id="todayDate">--</h3>
                <p>Today's Date</p>
            </div>
        </div>

        <div class="card main-card">
            <div class="card-header">
                <h4><i class="fas fa-graduation-cap me-2"></i>Student Management System</h4>
                <a href="/add/user" class="btn-add-new"><i class="fas fa-plus"></i>Add New Student</a>
            </div>
            
            <div class="card-body">
                <div class="search-container">
                    <i class="fas fa-search"></i>
                    <input type="text" class="form-control" id="searchInput" placeholder="Search by name, email, phone, course, or year...">
                </div>
                
                @if(Session::has('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fas fa-check-circle me-2"></i>{{Session::get('success')}}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif
                
                @if(Session::has('fail'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="fas fa-exclamation-triangle me-2"></i>{{Session::get('fail')}}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif
                
                <div class="table-responsive">
                    <table class="table table-hover" id="studentsTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th><i class="fas fa-user me-2"></i>Full Name</th>
                                <th><i class="fas fa-envelope me-2"></i>Email</th>
                                <th><i class="fas fa-phone me-2"></i>Phone</th>
                                <th><i class="fas fa-book me-2"></i>Course</th>
                                <th><i class="fas fa-layer-group me-2"></i>Year Level</th>
                                <th><i class="fas fa-calendar-plus me-2"></i>Registered</th>
                                <th><i class="fas fa-calendar-check me-2"></i>Updated</th>
                                <th class="text-center"><i class="fas fa-cogs me-2"></i>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(count($all_users) > 0)
                                @foreach($all_users as $item)
                                <tr>
                                    <td><span class="row-badge">{{$loop->iteration}}</span></td>
                                    <td>{{$item->name}}</td>
                                    <td>{{$item->email}}</td>
                                    <td>{{$item->phone_number}}</td>
                                    <td>{{$item->course}}</td>
                                    <td><span class="badge bg-primary">{{$item->year_level}}</span></td>
                                    <td>{{date('M d, Y', strtotime($item->created_at))}}</td>
                                    <td>{{date('M d, Y', strtotime($item->updated_at))}}</td>
                                    <td class="action-btns">
                                        <a href="/edit/{{$item->id}}" class="btn btn-primary btn-sm">
                                            <i class="fas fa-edit"></i>Edit
                                        </a>
                                        <form action="/delete/{{$item->id}}" method="POST" style="display:inline" onsubmit="return confirm('Delete this student?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash"></i>Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            @else
                            <tr>
                                <td colspan="9" class="empty-state">
                                    <div class="icon"><i class="fas fa-users"></i></div>
                                    <h5>No Students Found</h5>
                                </td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const rows = document.querySelectorAll('#studentsTable tbody tr');
            const totalStudents = rows.length > 0 && !rows[0].querySelector('.empty-state') ? rows.length : 0;
            
            document.getElementById('totalStudents').textContent = totalStudents;
            document.getElementById('activeStudents').textContent = totalStudents;
            
            const today = new Date();
            document.getElementById('todayDate').textContent = today.toLocaleDateString('en-US', {month: 'short', day: 'numeric'});
        });

        document.getElementById('searchInput').addEventListener('keyup', function() {
            const filter = this.value.toLowerCase();
            const rows = document.querySelectorAll('#studentsTable tbody tr');
            
            rows.forEach(row => {
                if (row.querySelector('.empty-state')) return;
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(filter) ? '' : 'none';
            });
        });

        setTimeout(function() {
            document.querySelectorAll('.alert').forEach(alert => {
                new bootstrap.Alert(alert).close();
            });
        }, 5000);
    </script>
</body>
</html>
