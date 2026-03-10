<x-app-layout>
    <x-slot name="header">
        Backup & Restore System
    </x-slot>

    <style>
        .backup-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        .system-overview {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .overview-card {
            background: white;
            border-radius: 8px;
            padding: 1.5rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
        }

        .overview-card h3 {
            color: #4a5568;
            font-size: 0.9rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.5rem;
        }

        .overview-card .value {
            font-size: 1.5rem;
            font-weight: 700;
            color: #2d3748;
        }

        .overview-card .subtext {
            font-size: 0.8rem;
            color: #718096;
            margin-top: 0.25rem;
        }

        .progress-bar {
            width: 100%;
            height: 8px;
            background: #e2e8f0;
            border-radius: 4px;
            margin-top: 0.5rem;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #A00028, #8B0022);
            border-radius: 4px;
            transition: width 0.3s ease;
        }

        .action-section {
            background: white;
            border-radius: 8px;
            padding: 2rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
            margin-bottom: 2rem;
        }

        .section-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 1.5rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid #A00028;
        }

        .backup-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .backup-btn {
            background: white;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            padding: 1.5rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .backup-btn:hover {
            border-color: #A00028;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(160, 0, 40, 0.1);
        }

        .backup-btn i {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            display: block;
        }

        .backup-btn.primary {
            background: linear-gradient(135deg, #A00028, #8B0022);
            color: white;
            border-color: #A00028;
        }

        .backup-btn.primary:hover {
            background: linear-gradient(135deg, #8B0022, #750019);
        }

        .btn-text {
            font-weight: 600;
            font-size: 1rem;
            margin-bottom: 0.25rem;
        }

        .btn-desc {
            font-size: 0.8rem;
            opacity: 0.8;
        }

        .backup-list {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }

        .backup-table {
            width: 100%;
            border-collapse: collapse;
        }

        .backup-table th {
            background: #f7fafc;
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            color: #4a5568;
            border-bottom: 1px solid #e2e8f0;
        }

        .backup-table td {
            padding: 1rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .backup-table tr:hover {
            background: #f7fafc;
        }

        .file-type {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .file-type.sql {
            background: #e6fffa;
            color: #234e52;
        }

        .file-type.zip {
            background: #ebf8ff;
            color: #1a365d;
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }

        .btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 4px;
            font-weight: 600;
            font-size: 0.8rem;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.2s ease;
        }

        .btn-download {
            background: #A00028;
            color: white;
        }

        .btn-download:hover {
            background: #8B0022;
        }

        .btn-delete {
            background: #e53e3e;
            color: white;
        }

        .btn-delete:hover {
            background: #c53030;
        }

        .btn-restore {
            background: #38a169;
            color: white;
        }

        .btn-restore:hover {
            background: #2f855a;
        }

        .restore-section {
            background: #f0fff4;
            border: 1px solid #9ae6b4;
            border-radius: 8px;
            padding: 1.5rem;
            margin-top: 2rem;
        }

        .restore-form {
            display: flex;
            gap: 1rem;
            align-items: end;
        }

        .form-group {
            flex: 1;
        }

        .form-label {
            display: block;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 0.5rem;
        }

        .form-select {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            background: white;
        }

        .alert {
            padding: 1rem;
            border-radius: 4px;
            margin-bottom: 1rem;
        }

        .alert-success {
            background: #f0fff4;
            border: 1px solid #9ae6b4;
            color: #2f855a;
        }

        .alert-error {
            background: #fed7d7;
            border: 1px solid #feb2b2;
            color: #c53030;
        }

        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #718096;
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        @media (max-width: 768px) {
            .backup-container {
                padding: 1rem;
            }

            .backup-actions {
                grid-template-columns: 1fr;
            }

            .restore-form {
                flex-direction: column;
            }

            .action-buttons {
                flex-direction: column;
            }
        }
    </style>

    <div class="backup-container">
        <!-- System Overview -->
        <div class="system-overview">
            <div class="overview-card">
                <h3>Disk Usage</h3>
                <div class="value">{{ $diskSpace['used'] }} / {{ $diskSpace['total'] }}</div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: {{ $diskSpace['percent_used'] }}%"></div>
                </div>
                <div class="subtext">{{ $diskSpace['free'] }} available</div>
            </div>

            <div class="overview-card">
                <h3>Database Size</h3>
                <div class="value">{{ $databaseSize }}</div>
                <div class="subtext">Current database size</div>
            </div>

            <div class="overview-card">
                <h3>Backup Files</h3>
                <div class="value">{{ count($backupFiles) }}</div>
                <div class="subtext">Total backup files</div>
            </div>

            <div class="overview-card">
                <h3>Last Backup</h3>
                <div class="value">
                    @if(count($backupFiles) > 0)
                        {{ date('M j, Y', $backupFiles[0]['modified']) }}
                    @else
                        Never
                    @endif
                </div>
                <div class="subtext">Most recent backup</div>
            </div>
        </div>

        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            </div>
        @endif

        <!-- Backup Actions -->
        <div class="action-section">
            <h2 class="section-title">Create New Backup</h2>
            <div class="backup-actions">
                <form action="{{ route('admin.backup.create') }}" method="POST" class="backup-btn primary">
                    @csrf
                    <input type="hidden" name="type" value="database">
                    <button type="submit" style="background: none; border: none; color: inherit; width: 100%; cursor: pointer;">
                        <i class="fas fa-database"></i>
                        <div class="btn-text">Database Backup</div>
                        <div class="btn-desc">Backup only database</div>
                    </button>
                </form>

                <form action="{{ route('admin.backup.create') }}" method="POST" class="backup-btn">
                    @csrf
                    <input type="hidden" name="type" value="full">
                    <button type="submit" style="background: none; border: none; color: inherit; width: 100%; cursor: pointer;">
                        <i class="fas fa-server"></i>
                        <div class="btn-text">Full System Backup</div>
                        <div class="btn-desc">Database + Files</div>
                    </button>
                </form>
            </div>
        </div>

        <!-- Backup Files List -->
        <div class="action-section">
            <h2 class="section-title">Backup Files</h2>

            @if(count($backupFiles) > 0)
            <div class="backup-list">
                <table class="backup-table">
                    <thead>
                        <tr>
                            <th>File Name</th>
                            <th>Type</th>
                            <th>Size</th>
                            <th>Date Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($backupFiles as $file)
                        <tr>
                            <td>
                                <i class="fas fa-file-{{ $file['type'] === 'zip' ? 'archive' : 'code' }}"></i>
                                {{ $file['name'] }}
                            </td>
                            <td>
                                <span class="file-type {{ $file['type'] }}">
                                    {{ strtoupper($file['type']) }}
                                </span>
                            </td>
                            <td>{{ $file['size'] }}</td>
                            <td>{{ date('M j, Y g:i A', $file['modified']) }}</td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('admin.backup.download', $file['name']) }}" class="btn btn-download">
                                        <i class="fas fa-download"></i> Download
                                    </a>
                                    <form action="{{ route('admin.backup.delete', $file['name']) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this backup?')">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="empty-state">
                <i class="fas fa-folder-open"></i>
                <h3>No Backup Files</h3>
                <p>Create your first backup to get started.</p>
            </div>
            @endif
        </div>

        <!-- Restore Section -->
        @if(count($backupFiles) > 0)
        <div class="restore-section">
            <h2 class="section-title" style="color: #2f855a;">Restore Database</h2>
            <p style="margin-bottom: 1rem; color: #4a5568;">
                <i class="fas fa-exclamation-triangle"></i>
                <strong>Warning:</strong> Restoring a backup will replace your current database. This action cannot be undone.
            </p>

            <form action="{{ route('admin.backup.restore') }}" method="POST" class="restore-form">
                @csrf
                <div class="form-group">
                    <label class="form-label">Select Backup File</label>
                    <select name="backup_file" class="form-select" required>
                        <option value="">Choose a backup file...</option>
                        @foreach($backupFiles as $file)
                            @if($file['type'] === 'sql')
                                <option value="{{ $file['name'] }}">{{ $file['name'] }} ({{ $file['size'] }})</option>
                            @endif
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-restore" onclick="return confirm('WARNING: This will overwrite your current database. Are you sure you want to continue?')">
                    <i class="fas fa-undo"></i> Restore Database
                </button>
            </form>
        </div>
        @endif
    </div>
</x-app-layout>
