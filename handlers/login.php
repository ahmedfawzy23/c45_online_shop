<?php


require_once '../App.php';


if ($request->isPost() && $request->has('login')) {
    $email = $request->post('email');
    $password = $request->post('password');

    $validator->validate('email', $email, ['required', 'email']);
    $validator->validate('password', $password, ['required', 'string']);

    if ($validator->hasErrors()) {
        $session->set('errors', $validator->getErrors());
        $session->setOldValue('email', $email);
        $request->back();
    }

    if ($admin->attempt($email, $password)) {
        $session->push('success', 'Logged in successfully');
        $request->redirect('../index.php');
    } else {
        $session->push('errors', 'Failed to login');
        $request->redirect('../login.php');
    }
} else {
    $request->back();
}
