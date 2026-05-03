<?php
/**
 * CompetencesController — Tableau de synthèse BTS SIO
 */
class CompetencesController extends Controller
{
    public function index(): void
    {
        $this->render('competences', [
            'title'       => 'Compétences BTS | Swann Phibel',
            'currentPage' => 'competences',
        ]);
    }
}
