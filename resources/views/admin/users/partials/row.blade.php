    @forelse ($users as $user)
        @php
            $firstName = $user->first_name ?? '';
            $lastName = $user->last_name ?? '';
            $fullName = trim($firstName . ' ' . $lastName);

            if ($fullName === '') {
                $fullName = $user->name ?? 'Unnamed User';
            }

            $roleValue = $user->role instanceof \BackedEnum ? $user->role->value : $user->role;

            $statusValue = $user->status instanceof \BackedEnum ? $user->status->value : $user->status;

            $statusLabels = [
                'active' => 'Active',
                'is_active' => 'Active',
                'inactive' => 'Inactive',
                'suspended' => 'Suspended',
            ];

            $statusClass = match ($statusValue) {
                'active', 'is_active' => 'status-active',
                'inactive' => 'status-inactive',
                'suspended' => 'status-suspended',
                default => 'status-default',
            };

            $roleLabel = $user->role_label;
            $statusLabel = $statusLabels[$statusValue] ?? ucfirst((string) $statusValue);

            $photo = $user->photo ? asset('storage/' . $user->photo) : null;
        @endphp

        <tr>
            {{-- User Details --}}
            <td>
                <div class="user-info">
                    <div class="user-avatar">
                        @if ($photo)
                            <img src="{{ $photo }}" alt="{{ $fullName }}" class="user-photo">
                        @else
                            <span>
                                {{ strtoupper(substr($firstName ?: $fullName, 0, 1)) }}
                            </span>
                        @endif
                    </div>

                    <div class="user-details">
                        <strong>{{ $fullName }}</strong>

                        <span>{{ $user->email }}</span>

                        @if ($user->username)
                            <small>@ {{ $user->username }}</small>
                        @endif
                    </div>
                </div>
            </td>

            {{-- User ID --}}
            <td>
                <span class="user-id">#{{ $user->id }}</span>
            </td>

            {{-- Role --}}
            <td>
                <span class="role-badge role-{{ $roleValue }}">
                    {{ $roleLabel }}
                </span>
            </td>

            {{-- Phone --}}
            <td>
                {{ $user->phone_number ?: 'Not provided' }}
            </td>

            {{-- Status --}}
            <td>
                <span class="status-badge {{ $statusClass }}">
                    {{ $statusLabel }}
                </span>
            </td>

            {{-- Password --}}
            <td>
                @if (!empty($user->password))
                    <span class="password-set">
                        <i class="material-icons">check_circle</i>
                        Set
                    </span>
                @else
                    <span class="password-not-set">
                        <i class="material-icons">cancel</i>
                        Not set
                    </span>
                @endif
            </td>

            {{-- Last Login --}}
            <td>
                @if ($user->last_login_at ?? false)
                    <div class="last-login">
                        <span>
                            {{ \Illuminate\Support\Carbon::parse($user->last_login_at)->format('d M Y') }}
                        </span>
                        <small>
                            {{ \Illuminate\Support\Carbon::parse($user->last_login_at)->format('h:i A') }}
                        </small>
                    </div>
                @else
                    <span class="never-login">Never</span>
                @endif
            </td>

            {{-- Actions --}}
            <td>
                <div class="action-buttons">
                    <a href="{{ route('admin.users.show', $user) }}" class="action-btn view-btn" title="View user">
                        <i class="material-icons">visibility</i>
                    </a>

                    <a href="{{ route('admin.users.edit', $user) }}" class="action-btn edit-btn" title="Edit user">
                        <i class="material-icons">edit</i>
                    </a>

                    @if (auth()->id() !== $user->id)
                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="delete-form"
                            onsubmit="return confirm('Are you sure you want to delete this user?');">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="action-btn delete-btn" title="Delete user">
                                <i class="material-icons">delete</i>
                            </button>
                        </form>
                    @else
                        <button type="button" class="action-btn delete-btn" title="You cannot delete your own account"
                            disabled>
                            <i class="material-icons">delete</i>
                        </button>
                    @endif
                </div>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="8" class="empty-table">
                <div class="empty-state">
                    <i class="material-icons">person_search</i>
                    <h3>No users found</h3>
                    <p>Try changing your search or filter criteria.</p>
                </div>
            </td>
        </tr>
    @endforelse
