<?php
/**
 * ExperienceController — Page Parcours / Expériences
 */
class ExperienceController extends Controller
{
    public function index(): void
    {
        $this->render('experience', [
            'title'       => 'Expériences | Swann Phibel',
            'currentPage' => 'experience',
        ]);
    }
}
