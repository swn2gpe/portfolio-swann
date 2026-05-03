<?php
/**
 * AboutController — Page À propos
 */
class AboutController extends Controller
{
    public function index(): void
    {
        $this->render('about', [
            'title'       => 'À Propos | Swann Phibel',
            'currentPage' => 'about',
        ]);
    }
}
