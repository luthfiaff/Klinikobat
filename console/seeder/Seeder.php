<?php

namespace console\seeder;

use yii\rbac\DbManager;
use diecoding\seeder\TableSeeder;
use Yii;

/**
 * Default Seeder
 */
class Seeder extends TableSeeder
{
    /**
     * Default execution
     *
     * @return void
     */
    public function run()
    {
        $this->createUserRoles();
        $this->createUsers();
        $this->assignUserRoles();
        $this->assignPermissionsToRoles();
        
        // ModelTableSeeder::create()->run();
    }

    private function createUserRoles()
    {
        $auth = Yii::$app->authManager;

        // Buat role admin jika belum ada
        if (!$auth->getRole('admin')) {
            $adminRole = $auth->createRole('admin');
            $adminRole->description = 'Administrator role';
            $auth->add($adminRole);
        }

        // Buat role user jika belum ada
        if (!$auth->getRole('user')) {
            $userRole = $auth->createRole('user');
            $userRole->description = 'User role';
            $auth->add($userRole);
        }

        // Tambahkan roles ke tabel user_roles jika belum ada
        $roles = [
            ['role' => 'admin'],
            ['role' => 'user'],
        ];

        foreach ($roles as $role) {
            Yii::$app->db->createCommand()->insert('{{%user_roles}}', $role)->execute();
        }
    }

    private function createUsers()
    {
        $users = [
            [
                'email' => 'admin@gmail.com',
                'username' => 'admin',
                'password' => Yii::$app->security->generatePasswordHash('5432112345'),
                'fullname' => 'Admin User',
                'gender' => 'laki-laki',
                'address' => 'Bandung',
                'phone' => '123456789',
                'position' => 'Administrator',
                'user_role_id' => 1, // ID role admin
                'auth_key' => Yii::$app->security->generateRandomString(),
                'access_token' => Yii::$app->security->generateRandomString(),
            ],
            [
                'email' => 'user@gmail.com',
                'username' => 'user',
                'password' => Yii::$app->security->generatePasswordHash('5432112345'),
                'fullname' => 'User',
                'gender' => 'perempuan',
                'address' => 'Bandung',
                'phone' => '987654321',
                'position' => 'Staff',
                'user_role_id' => 2, // ID role employee
                'auth_key' => Yii::$app->security->generateRandomString(),
                'access_token' => Yii::$app->security->generateRandomString(),
            ],
        ];

        foreach ($users as $user) {
            Yii::$app->db->createCommand()->insert('{{%users}}', $user)->execute();
        }
    }

    private function assignUserRoles()
    {
        $auth = Yii::$app->authManager;

        $adminRole = $auth->getRole('admin');
        $userRole = $auth->getRole('user');

        // Assign role 'admin' ke user dengan ID 1
        if ($adminRole) {
            $auth->assign($adminRole, 1);
        }

        // Assign role 'employee' ke user dengan ID 2
        if ($userRole) {
            $auth->assign($userRole, 2);
        }
    }

    private function assignPermissionsToRoles()
    {
        $auth = Yii::$app->authManager;
    
        // Create permissions if not exist
        if (!$auth->getPermission('adminAccess')) {
            $adminAccess = $auth->createPermission('adminAccess');
            $adminAccess->description = 'Access for admin';
            if ($auth->add($adminAccess)) {
                Yii::info('adminAccess permission created successfully.');
            } else {
                Yii::error('Failed to create adminAccess permission.');
            }
        }
    
        if (!$auth->getPermission('userAccess')) {
            $userAccess = $auth->createPermission('userAccess');
            $userAccess->description = 'Access for user';
            if ($auth->add($userAccess)) {
                Yii::info('userAccess permission created successfully.');
            } else {
                Yii::error('Failed to create userAccess permission.');
            }
        }
    
        // Assign permissions to admin role
        $adminRole = $auth->getRole('admin');
        $adminAccess = $auth->getPermission('adminAccess');
        if ($adminRole && $adminAccess) {
            if ($auth->addChild($adminRole, $adminAccess)) {
                Yii::info('adminAccess permission assigned to admin role successfully.');
            } else {
                Yii::error('Failed to assign adminAccess permission to admin role.');
            }
        }
    
        // Assign permissions to user role
        $userRole = $auth->getRole('user');
        $userAccess = $auth->getPermission('userAccess');
        if ($userRole && $userAccess) {
            if ($auth->addChild($userRole, $userAccess)) {
                Yii::info('userAccess permission assigned to user role successfully.');
            } else {
                Yii::error('Failed to assign userAccess permission to user role.');
            }
        }
    }
}
