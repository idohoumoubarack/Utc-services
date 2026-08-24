<table>
    <thead>
        <tr>
            <th colspan="2" style="background-color: #2D3E51; color: #FDD500; font-size: 16px; font-weight: bold; text-align: center; padding: 12px;">
                RAPPORT STATISTIQUE - UTC-ACADEMY
            </th>
        </tr>
        <tr>
            <th colspan="2" style="background-color: #FDD500; color: #2D3E51; text-align: center; padding: 8px;">
                Généré le {{ now()->format('d/m/Y à H:i') }}
            </th>
        </tr>
    </thead>
    <tbody>
        <tr><td colspan="2" style="height: 10px;"></td></tr>

        <!-- Statistiques globales -->
        <tr>
            <td colspan="2" style="background-color: #2D3E51; color: #FDD500; font-weight: bold; padding: 8px;">
                STATISTIQUES GLOBALES
            </td>
        </tr>
        <tr>
            <td style="padding: 6px; font-weight: bold;">Total des inscriptions</td>
            <td style="padding: 6px;">{{ $stats['total'] }}</td>
        </tr>
        <tr>
            <td style="padding: 6px; font-weight: bold;">Inscriptions ce mois</td>
            <td style="padding: 6px;">{{ $stats['this_month'] }}</td>
        </tr>

        <tr><td colspan="2" style="height: 10px;"></td></tr>

        <!-- Répartition par statut -->
        <tr>
            <td colspan="2" style="background-color: #2D3E51; color: #FDD500; font-weight: bold; padding: 8px;">
                RÉPARTITION PAR STATUT
            </td>
        </tr>
        @foreach($stats['by_status'] as $status => $count)
        <tr>
            <td style="padding: 6px;">{{ match($status) {
                'pending' => 'En attente',
                'reviewing' => 'En examen',
                'accepted' => 'Acceptée',
                'rejected' => 'Refusée',
                'waitlisted' => 'Liste d\'attente',
                default => $status
            } }}</td>
            <td style="padding: 6px;">{{ $count }} ({{ $stats['total'] > 0 ? round($count / $stats['total'] * 100, 1) : 0 }}%)</td>
        </tr>
        @endforeach

        <tr><td colspan="2" style="height: 10px;"></td></tr>

        <!-- Répartition par formation -->
        <tr>
            <td colspan="2" style="background-color: #2D3E51; color: #FDD500; font-weight: bold; padding: 8px;">
                RÉPARTITION PAR FORMATION
            </td>
        </tr>
        @foreach($stats['by_program'] as $program => $count)
        <tr>
            <td style="padding: 6px;">{{ $program }}</td>
            <td style="padding: 6px;">{{ $count }}</td>
        </tr>
        @endforeach

        <tr><td colspan="2" style="height: 10px;"></td></tr>

        <!-- Répartition par type de candidat -->
        <tr>
            <td colspan="2" style="background-color: #2D3E51; color: #FDD500; font-weight: bold; padding: 8px;">
                TYPE DE CANDIDAT
            </td>
        </tr>
        @foreach($stats['by_type'] as $type => $count)
        <tr>
            <td style="padding: 6px;">{{ $type === 'parent' ? 'Parent/Tuteur' : 'Candidat direct' }}</td>
            <td style="padding: 6px;">{{ $count }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
