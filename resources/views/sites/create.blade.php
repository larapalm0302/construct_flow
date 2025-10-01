<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Site Toevoegen</title>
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
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0,123,255,0.3);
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
            background: #007bff;
            color: white;
        }
        .btn-primary:hover {
            background: #0056b3;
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
    </style>
</head>
<body>
    <div class="container">
        <div class="navigation">
            <a href="/sites" class="nav-link">Sites</a>
            <a href="/projects" class="nav-link">Projecten</a>
        </div>
        
        <h1>Nieuwe Site Toevoegen</h1>
        
        <form action="{{ route('sites.store') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="site_code">Site Code *</label>
                <input type="text" id="site_code" name="site_code" value="{{ old('site_code') }}" placeholder="bijv. SITE-011" required>
                @error('site_code')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="name">Naam *</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="bijv. Office Complex Amsterdam" required>
                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="city">Stad *</label>
                <input type="text" id="city" name="city" value="{{ old('city') }}" placeholder="bijv. Amsterdam" required>
                @error('city')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="country">Land (2 letters) *</label>
                <input type="text" id="country" name="country" value="{{ old('country') }}" placeholder="bijv. NL" maxlength="2" required>
                @error('country')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Site Opslaan</button>
                <a href="{{ route('sites.index') }}" class="btn btn-secondary">Annuleren</a>
            </div>
        </form>
    </div>
</body>
</html>