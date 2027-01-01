<?php

namespace App\Http\Controllers;

use App\Models\Domaine;
use App\Models\Projet;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VitrineController extends Controller
{
    /**
     * Afficher la vitrine publique des projets validés (F08, RG07, RG11).
     */
    public function index(Request $request): View
    {
        $rechercheBrute = $request->query('recherche');
        $recherche = is_scalar($rechercheBrute)
            ? trim((string) $rechercheBrute)
            : '';

        $domaineBrut = $request->query('domaine');
        $domaine = is_scalar($domaineBrut) ? trim((string) $domaineBrut) : '';
        $domaineInvalide = $domaineBrut !== null
            && $domaineBrut !== ''
            && ($domaine === '' || ! ctype_digit($domaine));

        $domaines = Domaine::query()->orderBy('nom')->get();

        $projets = Projet::query()
            ->with('domaine')
            ->where('statut', Projet::STATUT_VALIDE)
            ->when($recherche !== '', function (Builder $query) use ($recherche) {
                $motif = '%'.addcslashes($recherche, '\\%_').'%';

                $query->where(function (Builder $query) use ($motif) {
                    $query->where('titre', 'ILIKE', $motif)
                        ->orWhere('resume', 'ILIKE', $motif)
                        ->orWhere('equipe', 'ILIKE', $motif);
                });
            })
            ->when($domaineInvalide, function (Builder $query) {
                $query->whereRaw('1 = 0');
            })
            ->when(! $domaineInvalide && $domaine !== '', function (Builder $query) use ($domaine) {
                $query->where('domaine_id', (int) $domaine);
            })
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        return view('vitrine.index', [
            'projets' => $projets,
            'domaines' => $domaines,
            'recherche' => $recherche,
            'domaine' => $domaine,
        ]);
    }

    /**
     * Afficher la fiche publique d'un projet validé (F08, RG07, RG11).
     */
    public function show(Projet $projet): View
    {
        abort_unless($projet->statut === Projet::STATUT_VALIDE, 404);

        $projet->load('domaine');

        return view('vitrine.show', compact('projet'));
    }
}
