<?php

namespace App\Controllers\Admin;

use App\Libraries\CareerPlan;
use App\Models\CareerProfileModel;
use App\Models\CareerReviewModel;
use App\Models\CvAtsTestModel;
use App\Models\CvModel;
use App\Models\UserModel;

/** Profils Carrière et CV adaptés que Yesmine relit et valide. */
class CareerReviews extends BaseAdminController
{
    private const HOME = 'admin/validations';

    private CareerReviewModel $reviews;

    public function __construct()
    {
        $this->reviews = new CareerReviewModel();
    }

    public function index()
    {
        return $this->render('admin/career/index', ['title' => 'Profils et CV à valider', 'reviews' => $this->reviews->listing()]);
    }

    public function show(int $id)
    {
        [$review, $user, $item] = $this->load($id);
        if ($item === null) {
            return $this->missing();
        }
        $tests = (new CvAtsTestModel())->where('user_id', $review['user_id'])->orderBy('id', 'DESC');
        if ($review['kind'] === 'cv') {
            return $this->render('admin/career/cv', ['title' => $item['titre'], 'review' => $review, 'user' => $user, 'cv' => $item]);
        }

        $test = $tests->first();
        if ($test) {
            $test['result'] = json_decode((string) $test['result'], true) ?: [];
        }
        $hasCv = (new CvModel())->where('user_id', $review['user_id'])->countAllResults() > 0;

        return $this->render('admin/career/profile', [
            'title'   => 'Profil Carrière',
            'review'  => $review,
            'user'    => $user,
            'profile' => $item,
            'plan'    => $review['content'] ?: CareerPlan::draft($item, $test, $hasCv),
            'isDraft' => $review['content'] === [],
        ]);
    }

    public function save(int $id)
    {
        [$review, $user, $item] = $this->load($id);
        if ($item === null) {
            return $this->missing();
        }
        $text    = fn (string $field, int $max): string => mb_substr(trim(strip_tags((string) $this->request->getPost($field))), 0, $max);
        $approve = $this->request->getPost('decision') === 'approved';
        $advice  = $text('advice', 4000);
        $back    = redirect()->to(base_url(self::HOME . '/' . $id));
        $data    = ['status' => $approve ? 'approved' : 'returned', 'advice' => $advice, 'reviewed_at' => date('Y-m-d H:i:s')];

        if ($review['kind'] === 'profile') {
            $plan = [];
            foreach (CareerReviewModel::PLAN as $part) {
                $plan[$part] = $text($part, 4000);
            }
            if ($approve && $plan['steps'] === '') {
                return $back->withInput()->with('error', 'Indiquez au moins une prochaine étape avant de valider le plan.');
            }
            $data['content'] = json_encode($plan, JSON_UNESCAPED_UNICODE);
        }
        if (! $approve && $advice === '') {
            return $back->withInput()->with('error', 'Écrivez dans le message ce que la personne doit compléter.');
        }

        $this->reviews->update($id, $data);
        $sent = $this->notify($user, $review, $item);

        return redirect()->to(base_url(self::HOME))->with('success', ($approve ? 'Validé.' : 'Demande de complément enregistrée.')
            . ($sent ? ' La personne est prévenue par email.' : ' L’email n’a pas pu partir : la personne verra votre réponse dans son compte.'));
    }

    /** @return array{0: ?array, 1: ?array, 2: ?array} demande, client, puis profil ou CV */
    private function load(int $id): array
    {
        $review = $this->reviews->find($id);
        if (! $review) {
            return [null, null, null];
        }
        $review['content'] = json_decode((string) $review['content'], true) ?: [];
        $userId = (int) $review['user_id'];
        $model  = $review['kind'] === 'cv' ? new CvModel() : new CareerProfileModel();
        $user   = (new UserModel())->find($userId);

        return [$review, $user, $user ? $model->findOwned((int) $review['item_id'], $userId) : null];
    }

    private function missing()
    {
        return redirect()->to(base_url(self::HOME))->with('error', 'Ce profil ou ce CV n’existe plus.');
    }

    /** L'email ne contient ni le plan ni les réponses, seulement le lien vers le compte. */
    private function notify(array $user, array $review, array $item): bool
    {
        $isCv = $review['kind'] === 'cv';
        $say  = static fn (string $key): string => lang('Career.mail.' . $key, [], $item['langue']);
        try {
            $email = service('email');
            $email->clear();
            $email->setFrom((string) env('email.fromEmail', 'hello@yesminegharbi.com'), (string) env('email.fromName', 'Yesmine Gharbi'));
            $email->setTo($user['email']);
            $email->setSubject($say($isCv ? 'cv_subject' : 'profile_subject'));
            $email->setMessage($say('text') . "\n\n" . site_url($isCv ? 'mon-compte/cv/' . $review['item_id'] : 'mon-compte/profil-carriere'));

            if ($email->send()) {
                return true;
            }
            log_message('error', 'Career review email failed: SMTP send returned false.');
        } catch (\Throwable $e) {
            log_message('error', 'Career review email failed: ' . $e->getMessage());
        }

        return false;
    }
}
