<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Site Bewerken</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background-color: #f5f5f5;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #333;
            font-weight: 500;
        }
        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            box-sizing: border-box;
        }
        input:focus, select:focus {
            outline: none;
            border-color: #ffc107;
            box-shadow: 0 0 5px rgba(255,193,7,0.3);
        }
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-right: 10px;
            transition: background-color 0.3s;
        }
        .btn-primary {
            background: #ffc107;
            color: #212529;
        }
        .btn-primary:hover {
            background: #e0a800;
        }
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        .btn-secondary:hover {
            background: #545b62;
            text-decoration: none;
            color: white;
        }
        .form-actions {
            margin-top: 30px;
        }
        .error {
            color: #dc3545;
            font-size: 14px;
            margin-top: 5px;
        }
        .navigation {
            text-align: center;
            margin-bottom: 20px;
        }
        .nav-link {
            display: inline-block;
            margin: 0 10px;
            padding: 10px 20px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            transition: background-color 0.3s;
        }
        .nav-link:hover {
            background: #0056b3;
        }
        .site-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            border-left: 4px solid #ffc107;
        }
        .site-info h3 {
            margin: 0 0 10px 0;
            color: #333;
        }
        .site-code {
            color: #6c757d;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="navigation">
            <a href="/sites" class="nav-link">Sites</a>
            <a href="/projects" class="nav-link">Projecten</a>
        </div>
        
        <h1>Site Bewerken</h1>
        
        <div class="site-info">
            <h3>{{ $site->name }}</h3>
            <div class="site-code">Site Code: {{ $site->site_code }}</div>
        </div>
        
        <form action="{{ route('sites.update', $site) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="site_code">Site Code *</label>
                <input type="text" id="site_code" name="site_code" value="{{ old('site_code', $site->site_code) }}" required>
                @error('site_code')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="name">Naam *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $site->name) }}" required>
                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="city">Stad *</label>
                <input type="text" id="city" name="city" value="{{ old('city', $site->city) }}" required>
                @error('city')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="country">Land (2 letters) *</label>
                <input type="text" id="country" name="country" value="{{ old('country', $site->country) }}" maxlength="2" required>
                @error('country')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Wijzigingen Opslaan</button>
                <a href="{{ route('sites.index') }}" class="btn btn-secondary">Annuleren</a>
            </div>
        </form>
    </div>
</body>
</html>