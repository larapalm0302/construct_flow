<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Bewerken</title>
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
        .project-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            border-left: 4px solid #ffc107;
        }
        .project-info h3 {
            margin: 0 0 10px 0;
            color: #333;
        }
        .project-code {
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
        
        <h1>Project Bewerken</h1>
        
        <div class="project-info">
            <h3>{{ $project->name }}</h3>
            <div class="project-code">Project Code: {{ $project->project_code }}</div>
        </div>
        
        <form action="{{ route('projects.update', $project) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="project_code">Project Code *</label>
                <input type="text" id="project_code" name="project_code" value="{{ old('project_code', $project->project_code) }}" required>
                @error('project_code')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="name">Naam *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $project->name) }}" required>
                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="status">Status *</label>
                <select id="status" name="status" required>
                    <option value="">Selecteer een status</option>
                    <option value="planned" {{ old('status', $project->status) == 'planned' ? 'selected' : '' }}>Gepland</option>
                    <option value="active" {{ old('status', $project->status) == 'active' ? 'selected' : '' }}>Actief</option>
                    <option value="on_hold" {{ old('status', $project->status) == 'on_hold' ? 'selected' : '' }}>On Hold</option>
                    <option value="completed" {{ old('status', $project->status) == 'completed' ? 'selected' : '' }}>Voltooid</option>
                    <option value="cancelled" {{ old('status', $project->status) == 'cancelled' ? 'selected' : '' }}>Geannuleerd</option>
                </select>
                @error('status')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="start_date">Startdatum *</label>
                <input type="date" id="start_date" name="start_date" value="{{ old('start_date', $project->start_date) }}" required>
                @error('start_date')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Wijzigingen Opslaan</button>
                <a href="{{ route('projects.index') }}" class="btn btn-secondary">Annuleren</a>
            </div>
        </form>
    </div>
</body>
</html>