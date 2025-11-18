<?php

namespace app\controllers\admin;

use app\apps\Application\Gateway\Auth\AuthGatewayInterface;
use app\apps\Application\UseCase\LoginUser\LoginUserRequest;
use app\apps\Application\UseCase\LoginUser\LoginUserUseCase;
use app\apps\Application\UseCase\Logout\LogoutUseCase;
use app\apps\Infrastructure\View\Form\LoginForm;
use app\exceptions\WrongEmailException;
use app\exceptions\WrongPasswordException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * Class AuthController
 * @package backend\controllers
 */
class AuthController extends Controller
{
    public function __construct($id, $module, private LoginUserUseCase $loginUserUseCase, private LogoutUseCase $logoutUseCase, private AuthGatewayInterface $authGateway, $config = [])
    {
        parent::__construct($id, $module, $config);
    }

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'login' => ['post', 'get'],
                    'logout' => ['post'],
                ],
            ],
            'access' => [
                'class' => AccessControl::class,
                'except' => ['login'],
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['logout'],
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    public function actionLogin()
    {
        if (!$this->authGateway->isGuest()->isGuest) {
            return $this->goHome();
        }

        $this->layout = 'main-login';

        $form = new LoginForm();

        if ($form->load(\Yii::$app->request->post()) && $form->validate()) {

            try {

                $request = new LoginUserRequest($form->email, $form->password, $form->rememberMe);
                $response = ($this->loginUserUseCase)($request);

                if ($response->successLogin) {
                    return $this->goHome();
                }

            } catch (NotFoundHttpException $e) {
                \Yii::$app->session->setFlash('error', $e->getMessage());
            } catch (WrongEmailException $e) {
                $form->addError('email', $e->getMessage());
            } catch (WrongPasswordException $e) {
                $form->addError('password', $e->getMessage());
            }
        }

        return $this->render('login', [
            'model' => $form,
        ]);
    }

    public function actionLogout(): \yii\web\Response
    {
        ($this->logoutUseCase)();

        return $this->goHome();
    }
}