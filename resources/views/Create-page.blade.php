<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="shortcut icon" href="{{ asset('favicon-16x16.png') }}" type="image/png">


</head>
<style>
    .container {
        max-width: 800px;
    }

    .card {
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        animation: fadeInUp 0.6s ease-out;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .card-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        font-weight: 700;
        padding: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top-left-radius: 12px;
        border-top-right-radius: 12px;
    }

    .btn-back {
        background: rgba(255, 255, 255, 0.2);
        color: white;
        padding: 8px 20px;
        border-radius: 25px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-back:hover {
        background: rgba(255, 255, 255, 0.3);
        color: white;
        transform: translateY(-1px);
    }

    .form-control:focus, .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
    }

    .btn-success {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        padding: 10px 25px;
        border-radius: 25px;
        transition: all 0.3s ease;
        font-weight: 600;
        border: none;
    }

    .btn-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(17, 153, 142, 0.4);
    }

    .alert {
        border-radius: 10px;
        border: none;
    }

    .alert-danger {
        background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%);
        color: white;
    }

    .form-control.is-invalid {
        border-color: #dc3545;
    }

    .form-control.is-valid, .form-select.is-valid {
        border-color: #198754;
    }

    .invalid-feedback {
        display: block;
    }
</style>

<body class="bg-light">
    <div class="container py-5">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Add New Student</h4>
                <a href="/users" class="btn-back">← Back to List</a>
            </div>
            
            @if (Session::has('fail'))
                <div class="alert alert-danger m-3 d-block" role="alert">
                    {{Session::get('fail')}}
                </div>
            @endif
            
            <div class="card-body p-4">
                <form action="{{ route('AddUser')}}" method="post" id="studentForm">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="full_name" class="form-label fw-bold">Full Name *</label>
                        <input type="text" name="full_name" value="{{old('full_name')}}" class="form-control" id="full_name" placeholder="Enter Full Name">
                        <div class="invalid-feedback" id="nameError"></div>
                        @error('full_name')
                            <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-bold">Email *</label>
                        <input type="email" name="email" class="form-control" value="{{old('email')}}" id="email" placeholder="Enter Email">
                        @error('email')
                            <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="phone_number" class="form-label fw-bold">Phone Number *</label>
                        <input type="text" name="phone_number" value="{{old('phone_number')}}" class="form-control" id="phone_number" placeholder="Enter Phone Number">
                        @error('phone_number')
                            <span class="text-danger">{{$message}}</span>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="course" class="form-label fw-bold">Course *</label>
                            <select name="course" class="form-select" id="course">
                                <option value="" selected disabled>Select Course</option>
                                <option value="BS Information Technology" {{old('course') == 'BS Information Technology' ? 'selected' : ''}}>BS Information Technology</option>
                                <option value="BS Computer Science" {{old('course') == 'BS Computer Science' ? 'selected' : ''}}>BS Computer Science</option>         
                                <option value="BS Engineering" {{old('course') == 'BS Engineering' ? 'selected' : ''}}>BS Engineering</option>
                                <option value="BS Accountancy" {{old('course') == 'BS Accountancy' ? 'selected' : ''}}>BS Accountancy</option>
                                <option value="BS Nursing" {{old('course') == 'BS Nursing' ? 'selected' : ''}}>BS Nursing</option>
                                <option value="BS Education" {{old('course') == 'BS Education' ? 'selected' : ''}}>BS Education</option>
                                <option value="BS Psychology" {{old('course') == 'BS Psychology' ? 'selected' : ''}}>BS Psychology</option>
                            </select>
                            @error('course')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="year_level" class="form-label fw-bold">Year Level *</label>
                            <select name="year_level" class="form-select" id="year_level">
                                <option value="" selected disabled>Select Year Level</option>
                                <option value="1st Year" {{old('year_level') == '1st Year' ? 'selected' : ''}}>1st Year</option>
                                <option value="2nd Year" {{old('year_level') == '2nd Year' ? 'selected' : ''}}>2nd Year</option>
                                <option value="3rd Year" {{old('year_level') == '3rd Year' ? 'selected' : ''}}>3rd Year</option>
                                <option value="4th Year" {{old('year_level') == '4th Year' ? 'selected' : ''}}>4th Year</option>
                            </select>
                            @error('year_level')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label fw-bold">Password *</label>
                            <input type="password" name="password" class="form-control" id="password" placeholder="Enter Password">
                            @error('password')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="password_confirmation" class="form-label fw-bold">Confirm Password *</label>
                            <input type="password" name="password_confirmation" class="form-control" id="password_confirmation" placeholder="Confirm Password">
                            @error('password_confirmation')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-success mt-3 w-100">
                         Save New Student
                    </button>

                </form>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('full_name').addEventListener('input', function(e) {
            const input = e.target;
            const value = input.value.trim();
            const errorDiv = document.getElementById('nameError');
            
            input.classList.remove('is-invalid', 'is-valid');
            errorDiv.textContent = '';
            
            if (value.length === 0) return;
            
            const hasMinLength = value.length >= 2;
            const hasOnlyLettersAndSpaces = /^[A-Za-zÀ-ÿ\s'-]+$/.test(value);
            const hasReasonableVowels = checkVowelPattern(value);
            const hasNoExcessiveRepeats = !(/(.)\1{3,}/.test(value));
            const hasMultipleWords = value.split(/\s+/).length >= 2;
            const noExcessiveConsonants = !(/[bcdfghjklmnpqrstvwxyzBCDFGHJKLMNPQRSTVWXYZ]{6,}/.test(value));
            
            if (!hasOnlyLettersAndSpaces) {
                input.classList.add('is-invalid');
                errorDiv.textContent = 'Name should only contain letters, spaces, hyphens, and apostrophes.';
            } else if (!hasMinLength) {
                input.classList.add('is-invalid');
                errorDiv.textContent = 'Name must be at least 2 characters long.';
            } else if (!hasReasonableVowels) {
                input.classList.add('is-invalid');
                errorDiv.textContent = 'Please enter a valid name with proper vowel structure.';
            } else if (!hasNoExcessiveRepeats) {
                input.classList.add('is-invalid');
                errorDiv.textContent = 'Name contains too many repeated characters.';
            } else if (!noExcessiveConsonants) {
                input.classList.add('is-invalid');
                errorDiv.textContent = 'Please enter a realistic name (too many consecutive consonants).';
            } else if (!hasMultipleWords) {
                input.classList.add('is-invalid');
                errorDiv.textContent = 'Please enter both first and last name.';
            } else {
                input.classList.add('is-valid');
            }
        });
        
        function checkVowelPattern(name) {
            const cleanName = name.replace(/\s+/g, '').toLowerCase();
            const vowelCount = (cleanName.match(/[aeiou]/g) || []).length;
            const totalLength = cleanName.length;
            const vowelRatio = vowelCount / totalLength;
            return vowelRatio >= 0.2;
        }
        
        document.getElementById('studentForm').addEventListener('submit', function(e) {
            const nameInput = document.getElementById('full_name');
            
            if (nameInput.classList.contains('is-invalid') || 
                (!nameInput.classList.contains('is-valid') && nameInput.value.trim().length > 0)) {
                e.preventDefault();
                nameInput.focus();
                alert('Please enter a valid full name before submitting.');
            }
        });
    </script>
</body>
</html>