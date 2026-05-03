<?php
/**
 * PortfolioController — Page Réalisations
 */
class PortfolioController extends Controller
{
    public function index(): void
    {
        $this->render('portfolio', [
            'title'       => 'Portfolio | Swann Phibel',
            'currentPage' => 'portfolio',
        ]);
    }
}
