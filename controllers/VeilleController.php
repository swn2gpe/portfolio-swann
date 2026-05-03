<?php
/**
 * VeilleController — Page Veille Technologique
 */
class VeilleController extends Controller
{
    public function index(): void
    {
        $model  = new VeilleModel();
        $veille = $model->getAll();

        $this->render('veille', [
            'title'       => 'Veille Technologique | Swann Phibel',
            'currentPage' => 'veille',
            'veille'      => $veille,
        ]);
    }
}
