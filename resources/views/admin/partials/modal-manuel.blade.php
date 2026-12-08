@can('paiements.gerer')
<div class="modal fade" id="m-manuel" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content" style="border-radius:22px">
  <form class="modal-body p-4" method="POST" id="f-manuel" data-action="{{ route('admin.paiements.manuel', ['echeance' => '__ID__']) }}" data-confirmer="Le reçu sera émis et envoyé à la famille. Confirmer l’encaissement ?" data-bouton="Encaisser">@csrf
    <h2 class="h4 mb-1">Enregistrer un paiement</h2><p class="small text-gris mb-3" id="m-manuel-lib"></p>
    <label class="form-label">Moyen</label><select class="form-select mb-3" name="moyen">@foreach (config('eduplan.moyens') as $k => $m)<option value="{{ $k }}" @selected($k === 'virement')>{{ $m['libelle'] }}</option>@endforeach</select>
    <label class="form-label">Référence (n° de transaction, bordereau…)</label><input class="form-control" name="reference_externe" maxlength="100">
    <div class="d-flex justify-content-end gap-2 mt-4"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Annuler</button><button class="btn btn-success" type="submit">Encaisser</button></div>
  </form></div></div></div>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => document.getElementById('m-manuel').addEventListener('show.bs.modal', (e) => {
  const b = e.relatedTarget, f = document.getElementById('f-manuel');
  f.action = f.dataset.action.replace('__ID__', b.dataset.echeance); document.getElementById('m-manuel-lib').textContent = b.dataset.libelle; delete f.dataset.confirme;
}));
</script>
@endpush
@endcan
