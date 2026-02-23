<?php

if (!isset($router))
{
    die("Router not initialized");
}


// ========================================
// TEST
// ========================================

$router->get("/api/test", function ()
{
    (new TestController())->test();
});


// ========================================
// AUTH
// ========================================

$router->post("/api/auth/register", function ()
{
    (new AuthController())->register();
});

$router->post("/api/auth/login", function ()
{
    (new AuthController())->login();
});


// ========================================
// STUDENT
// ========================================

$router->post("/api/student/create", function ()
{
    (new StudentController())->create();
});

$router->get("/api/student/profile", function ()
{
    (new StudentController())->profile();
});


// ========================================
// DOCUMENT
// ========================================

$router->post("/api/document/upload", function ()
{
    (new DocumentController())->upload();
});

$router->get("/api/document/my", function ()
{
    (new DocumentController())->myDocuments();
});


// ========================================
// APPLICATION
// ========================================

$router->post("/api/application/submit", function ()
{
    (new ApplicationController())->submit();
});

$router->get("/api/application/my", function ()
{
    (new ApplicationController())->myApplications();
});

$router->get("/api/application/status", function ()
{
    (new ApplicationController())->status();
});


// ========================================
// CLERK
// ========================================

$router->get("/api/clerk/pending", function ()
{
    (new ApplicationController())->clerkPending();
});

$router->post("/api/clerk/approve", function ()
{
    (new ApplicationController())->clerkApprove();
});

$router->post("/api/clerk/reject", function ()
{
    (new ApplicationController())->clerkReject();
});


// ========================================
// HOD
// ========================================

$router->get("/api/hod/pending", function ()
{
    (new ApplicationController())->hodPending();
});

$router->post("/api/hod/approve", function ()
{
    (new ApplicationController())->hodApprove();
});

$router->post("/api/hod/reject", function ()
{
    (new ApplicationController())->hodReject();
});


// ========================================
// PRINCIPAL
// ========================================

$router->get("/api/principal/pending", function ()
{
    (new ApplicationController())->principalPending();
});

$router->post("/api/principal/approve", function ()
{
    (new ApplicationController())->principalApprove();
});

$router->post("/api/principal/reject", function ()
{
    (new ApplicationController())->principalReject();
});


// ========================================
// CERTIFICATE
// ========================================

$router->get("/api/certificate/download", function ()
{
    (new CertificateController())->download();
});


// ========================================
// NOTIFICATIONS
// ========================================

$router->get("/api/notifications/my", function ()
{
    (new NotificationController())->myNotifications();
});