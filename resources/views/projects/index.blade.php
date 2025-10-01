<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projecten Overzicht</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background-color: #f5f5f5;
        }
        .container {
            max-width: 800px;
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
        .projects-list {
            list-style: none;
            padding: 0;
        }
        .project-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            margin: 10px 0;
            background: #f8f9fa;
            border-left: 4px solid #28a745;
            border-radius: 4px;
            transition: background-color 0.3s;
        }
        .project-item:hover {
            background: #e9ecef;
        }
        .project-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-grow: 1;
        }
        .project-code {
            font-weight: bold;
            color: #28a745;
            font-size: 14px;
        }
        .project-name {
            color: #333;
            font-size: 16px;
        }
        .edit-button {
            background: #ffc107;
            color: #212529;
            border: none;
            padding: 8px 12px;
            border-radius: 4px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 14px;
            font-weight: 500;
            transition: background-color 0.3s;
            margin-left: 15px;
        }
        .edit-button:hover {
            background: #e0a800;
            color: #212529;
            text-decoration: none;
        }
        .edit-icon {
            font-size: 14px;
        }
        .delete-button {
            background: #dc3545;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 4px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 14px;
            font-weight: 500;
            transition: background-color 0.3s;
            margin-left: 10px;
            cursor: pointer;
        }
        .delete-button:hover {
            background: #c82333;
            color: white;
            text-decoration: none;
        }
        .delete-icon {
            font-size: 14px;
        }
        .action-buttons {
            display: flex;
            gap: 10px;
        }
        .count {
            text-align: center;
            margin-top: 20px;
            color: #6c757d;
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
        .add-button {
            background: #28a745;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 6px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 16px;
            font-weight: 500;
            transition: background-color 0.3s;
            margin-bottom: 20px;
        }
        .add-button:hover {
            background: #218838;
            color: white;
            text-decoration: none;
        }
        .add-icon {
            font-size: 18px;
            font-weight: bold;
        }
        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        .header-section h1 {
            margin: 0;
        }
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid transparent;
            border-radius: 4px;
        }
        .alert-success {
            color: #155724;
            background-color: #d4edda;
            border-color: #c3e6cb;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="navigation">
            <a href="/sites" class="nav-link">Sites</a>
            <a href="/projects" class="nav-link">Projecten</a>
        </div>
        
        <div class="header-section">
            <h1>Projecten Overzicht</h1>
            <a href="/projects/create" class="add-button">
                <span class="add-icon">+</span>
                Project toevoegen
            </a>
        </div>
        
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        
        @if($projects->count() > 0)
            <ul class="projects-list">
                @foreach($projects as $project)
                    <li class="project-item">
                        <div class="project-info">
                            <div class="project-code">{{ $project->project_code }}</div>
                            <div class="project-name">{{ $project->name }}</div>
                        </div>
                        <div class="action-buttons">
                            <a href="/projects/{{ $project->id }}/edit" class="edit-button">
                                <span class="edit-icon">✏️</span>
                                Bewerken
                            </a>
                            <form action="{{ route('projects.destroy', $project) }}" method="POST" style="display: inline;" onsubmit="return confirm('Weet je zeker dat je dit project wilt verwijderen?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete-button">
                                    <span class="delete-icon">✖️</span>
                                    Verwijderen
                                </button>
                            </form>
                        </div>
                    </li>
                @endforeach
            </ul>
            
            <div class="count">
                Totaal: {{ $projects->count() }} projecten
            </div>
        @else
            <p style="text-align: center; color: #6c757d;">Geen projecten gevonden.</p>
        @endif
    </div>
</body>
</html>