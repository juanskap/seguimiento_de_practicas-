{{-- Bloque común de firmas de los formatos. --}}
<table class="signatures">
    {{-- Firmas del tutor empresarial, académico y responsable institucional. --}}
    <tr>
        <td><div class="line">{{ $companyTutor?->displayName() ?? '—' }}<br><span class="small">Tutor / supervisor empresarial</span></div></td>
        <td><div class="line">{{ $academicTutor?->user?->name ?? '—' }}<br><span class="small">Tutor académico</span></div></td>
        <td><div class="line">{{ $input['responsible'] ?? $institute['responsible'] }}<br><span class="small">{{ $institute['responsible_position'] }}</span></div></td>
    </tr>
</table>
