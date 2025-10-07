<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class LogActvitiesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('log_actvities')->delete();
        
        \DB::table('log_actvities')->insert(array (
            0 => 
            array (
                'id' => 1,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 11:28:10',
                'updated_at' => '2025-07-26 11:28:10',
            ),
            1 => 
            array (
                'id' => 2,
                'user_id' => 1,
                'username' => 'guest',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 11:28:43',
                'updated_at' => '2025-07-26 11:28:43',
            ),
            2 => 
            array (
                'id' => 3,
                'user_id' => 1,
                'username' => 'guest',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '2',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 11:28:59',
                'updated_at' => '2025-07-26 11:28:59',
            ),
            3 => 
            array (
                'id' => 4,
                'user_id' => 1,
                'username' => 'guest',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '3',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 11:29:47',
                'updated_at' => '2025-07-26 11:29:47',
            ),
            4 => 
            array (
                'id' => 5,
                'user_id' => 1,
                'username' => 'guest',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '4',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 11:30:09',
                'updated_at' => '2025-07-26 11:30:09',
            ),
            5 => 
            array (
                'id' => 6,
                'user_id' => 1,
                'username' => 'guest',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '5',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 11:30:31',
                'updated_at' => '2025-07-26 11:30:31',
            ),
            6 => 
            array (
                'id' => 7,
                'user_id' => 1,
                'username' => 'guest',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '6',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 12:04:14',
                'updated_at' => '2025-07-26 12:04:14',
            ),
            7 => 
            array (
                'id' => 8,
                'user_id' => 1,
                'username' => 'guest',
                'activity' => 'Hapus Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '1',
                'changes' => '{
"id": 1,
"title": "Dashboard",
"url": "\\/dashboard",
"icon": null,
"caret": 0,
"is_aktif": "on",
"parent_id": null,
"created_by": "admin",
"updated_by": "unknown",
"deleted_by": null,
"deleted_at": "2025-07-26T12:04:41.000000Z",
"created_at": "2025-07-26T11:28:43.000000Z",
"updated_at": "2025-07-26T12:04:41.000000Z"
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 12:04:41',
                'updated_at' => '2025-07-26 12:04:41',
            ),
            8 => 
            array (
                'id' => 9,
                'user_id' => 1,
                'username' => 'guest',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '7',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 12:09:59',
                'updated_at' => '2025-07-26 12:09:59',
            ),
            9 => 
            array (
                'id' => 10,
                'user_id' => 1,
                'username' => 'guest',
                'activity' => 'Hapus Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '7',
                'changes' => '{
"id": 7,
"title": "Dashboard",
"url": "\\/dashboard",
"icon": "<i class=\\"fa fa-laptop\\"><\\/i>",
"caret": 0,
"is_aktif": "on",
"parent_id": null,
"created_by": "admin",
"updated_by": "unknown",
"deleted_by": null,
"deleted_at": "2025-07-26T12:10:52.000000Z",
"created_at": "2025-07-26T12:09:58.000000Z",
"updated_at": "2025-07-26T12:10:52.000000Z"
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 12:10:52',
                'updated_at' => '2025-07-26 12:10:52',
            ),
            10 => 
            array (
                'id' => 11,
                'user_id' => 1,
                'username' => 'guest',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '1',
                'changes' => '{
"updated_by": {
"from": "unknown",
"to": "admin"
},
"updated_at": {
"from": "2025-07-26T12:04:14.000000Z",
"to": "2025-07-26 12:11:05"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 12:11:05',
                'updated_at' => '2025-07-26 12:11:05',
            ),
            11 => 
            array (
                'id' => 12,
                'user_id' => 1,
                'username' => 'guest',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '2',
                'changes' => '{
"icon": {
"from": null,
"to": "<i class=\\"fa-regular fa-sun\\"><\\/i>"
},
"updated_by": {
"from": "unknown",
"to": "admin"
},
"updated_at": {
"from": "2025-07-26T11:28:59.000000Z",
"to": "2025-07-26 12:17:57"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 12:17:57',
                'updated_at' => '2025-07-26 12:17:57',
            ),
            12 => 
            array (
                'id' => 13,
                'user_id' => 1,
                'username' => 'guest',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '3',
                'changes' => '{
"icon": {
"from": null,
"to": "<i class=\\"fa-regular fa-circle-user\\"><\\/i>"
},
"updated_by": {
"from": "unknown",
"to": "admin"
},
"updated_at": {
"from": "2025-07-26T11:29:47.000000Z",
"to": "2025-07-26 12:20:15"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 12:20:15',
                'updated_at' => '2025-07-26 12:20:15',
            ),
            13 => 
            array (
                'id' => 14,
                'user_id' => 1,
                'username' => 'guest',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '8',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 12:22:09',
                'updated_at' => '2025-07-26 12:22:09',
            ),
            14 => 
            array (
                'id' => 15,
                'user_id' => 1,
                'username' => 'guest',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '9',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 12:22:38',
                'updated_at' => '2025-07-26 12:22:38',
            ),
            15 => 
            array (
                'id' => 16,
                'user_id' => 1,
                'username' => 'guest',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '10',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 12:23:15',
                'updated_at' => '2025-07-26 12:23:15',
            ),
            16 => 
            array (
                'id' => 17,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '11',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 12:26:54',
                'updated_at' => '2025-07-26 12:26:54',
            ),
            17 => 
            array (
                'id' => 18,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '12',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 12:27:58',
                'updated_at' => '2025-07-26 12:27:58',
            ),
            18 => 
            array (
                'id' => 19,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '5',
                'changes' => '{
"url": {
"from": "\\/settings\\/role",
"to": "\\/settings\\/roles"
},
"updated_by": {
"from": "unknown",
"to": "admin"
},
"updated_at": {
"from": "2025-07-26T11:30:31.000000Z",
"to": "2025-07-26 12:35:27"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 12:35:27',
                'updated_at' => '2025-07-26 12:35:27',
            ),
            19 => 
            array (
                'id' => 20,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 12:41:53',
                'updated_at' => '2025-07-26 12:41:53',
            ),
            20 => 
            array (
                'id' => 21,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '2',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 12:42:20',
                'updated_at' => '2025-07-26 12:42:20',
            ),
            21 => 
            array (
                'id' => 22,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 13:10:47',
                'updated_at' => '2025-07-26 13:10:47',
            ),
            22 => 
            array (
                'id' => 23,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 13:17:51',
                'updated_at' => '2025-07-26 13:17:51',
            ),
            23 => 
            array (
                'id' => 24,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '2',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 13:18:08',
                'updated_at' => '2025-07-26 13:18:08',
            ),
            24 => 
            array (
                'id' => 25,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => '{
"updated_by": {
"from": "unknown",
"to": "admin"
},
"updated_at": {
"from": "2025-07-26T13:17:51.000000Z",
"to": "2025-07-26 13:28:50"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 13:28:50',
                'updated_at' => '2025-07-26 13:28:50',
            ),
            25 => 
            array (
                'id' => 26,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '2',
                'changes' => '{
"updated_by": {
"from": "unknown",
"to": "admin"
},
"updated_at": {
"from": "2025-07-26T13:18:08.000000Z",
"to": "2025-07-26 13:29:18"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 13:29:18',
                'updated_at' => '2025-07-26 13:29:18',
            ),
            26 => 
            array (
                'id' => 27,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '2',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 13:29:31',
                'updated_at' => '2025-07-26 13:29:31',
            ),
            27 => 
            array (
                'id' => 28,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 13:32:20',
                'updated_at' => '2025-07-26 13:32:20',
            ),
            28 => 
            array (
                'id' => 29,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 13:37:30',
                'updated_at' => '2025-07-26 13:37:30',
            ),
            29 => 
            array (
                'id' => 30,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '13',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 13:49:34',
                'updated_at' => '2025-07-26 13:49:34',
            ),
            30 => 
            array (
                'id' => 31,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '13',
                'changes' => '{
"parent_id": {
"from": null,
"to": "11"
},
"updated_by": {
"from": "unknown",
"to": "admin"
},
"updated_at": {
"from": "2025-07-26T13:49:34.000000Z",
"to": "2025-07-26 13:49:58"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 13:49:58',
                'updated_at' => '2025-07-26 13:49:58',
            ),
            31 => 
            array (
                'id' => 32,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '14',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 13:53:54',
                'updated_at' => '2025-07-26 13:53:54',
            ),
            32 => 
            array (
                'id' => 33,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '15',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 13:54:24',
                'updated_at' => '2025-07-26 13:54:24',
            ),
            33 => 
            array (
                'id' => 34,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '16',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:01:29',
                'updated_at' => '2025-07-26 14:01:29',
            ),
            34 => 
            array (
                'id' => 35,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '17',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:21:07',
                'updated_at' => '2025-07-26 14:21:07',
            ),
            35 => 
            array (
                'id' => 36,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '18',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:21:26',
                'updated_at' => '2025-07-26 14:21:26',
            ),
            36 => 
            array (
                'id' => 37,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '18',
                'changes' => '{
"url": {
"from": "\\/pendaf",
"to": "\\/pendaftaran"
},
"parent_id": {
"from": null,
"to": "4"
},
"updated_by": {
"from": "unknown",
"to": "admin"
},
"updated_at": {
"from": "2025-07-26T14:21:26.000000Z",
"to": "2025-07-26 14:21:51"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:21:51',
                'updated_at' => '2025-07-26 14:21:51',
            ),
            37 => 
            array (
                'id' => 38,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '18',
                'changes' => '{
"url": {
"from": "\\/pendaftaran",
"to": "\\/daftar\\/baru"
},
"parent_id": {
"from": 4,
"to": "18"
},
"updated_at": {
"from": "2025-07-26T14:21:51.000000Z",
"to": "2025-07-26 14:22:38"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:22:38',
                'updated_at' => '2025-07-26 14:22:38',
            ),
            38 => 
            array (
                'id' => 39,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '19',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:24:00',
                'updated_at' => '2025-07-26 14:24:00',
            ),
            39 => 
            array (
                'id' => 40,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '20',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:25:14',
                'updated_at' => '2025-07-26 14:25:14',
            ),
            40 => 
            array (
                'id' => 41,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '21',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:26:58',
                'updated_at' => '2025-07-26 14:26:58',
            ),
            41 => 
            array (
                'id' => 42,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '22',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:27:39',
                'updated_at' => '2025-07-26 14:27:39',
            ),
            42 => 
            array (
                'id' => 43,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '23',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:28:27',
                'updated_at' => '2025-07-26 14:28:27',
            ),
            43 => 
            array (
                'id' => 44,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '23',
                'changes' => '{
"icon": {
"from": null,
"to": "<i class=\\"fa-solid fa-percent\\"><\\/i>"
},
"updated_by": {
"from": "unknown",
"to": "admin"
},
"updated_at": {
"from": "2025-07-26T14:28:27.000000Z",
"to": "2025-07-26 14:29:16"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:29:16',
                'updated_at' => '2025-07-26 14:29:16',
            ),
            44 => 
            array (
                'id' => 45,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '24',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:30:12',
                'updated_at' => '2025-07-26 14:30:12',
            ),
            45 => 
            array (
                'id' => 46,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '25',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:31:47',
                'updated_at' => '2025-07-26 14:31:47',
            ),
            46 => 
            array (
                'id' => 47,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '26',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:32:42',
                'updated_at' => '2025-07-26 14:32:42',
            ),
            47 => 
            array (
                'id' => 48,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '27',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:33:31',
                'updated_at' => '2025-07-26 14:33:31',
            ),
            48 => 
            array (
                'id' => 49,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '28',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:34:11',
                'updated_at' => '2025-07-26 14:34:11',
            ),
            49 => 
            array (
                'id' => 50,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '24',
                'changes' => '{
"url": {
"from": "\\/naik_kelas",
"to": "\\/naik"
},
"updated_by": {
"from": "unknown",
"to": "admin"
},
"updated_at": {
"from": "2025-07-26T14:30:12.000000Z",
"to": "2025-07-26 14:40:50"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:40:50',
                'updated_at' => '2025-07-26 14:40:50',
            ),
            50 => 
            array (
                'id' => 51,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '29',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:41:16',
                'updated_at' => '2025-07-26 14:41:16',
            ),
            51 => 
            array (
                'id' => 52,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '24',
                'changes' => '{
"title": {
"from": "Kenaikan Kelas",
"to": "Naik Kelas"
},
"updated_at": {
"from": "2025-07-26T14:40:50.000000Z",
"to": "2025-07-26 14:41:42"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:41:42',
                'updated_at' => '2025-07-26 14:41:42',
            ),
            52 => 
            array (
                'id' => 53,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '30',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:42:14',
                'updated_at' => '2025-07-26 14:42:14',
            ),
            53 => 
            array (
                'id' => 54,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '26',
                'changes' => '{
"title": {
"from": "Pemasukan Umum",
"to": "Pemasukan"
},
"updated_by": {
"from": "unknown",
"to": "admin"
},
"updated_at": {
"from": "2025-07-26T14:32:42.000000Z",
"to": "2025-07-26 14:43:24"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 14:43:24',
                'updated_at' => '2025-07-26 14:43:24',
            ),
            54 => 
            array (
                'id' => 55,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update settings',
                'model_type' => 'Modules\\Settings\\Models\\settings',
                'model_id' => '1',
                'changes' => '{
"alamat": {
"from": null,
"to": "Bekasi"
},
"email": {
"from": null,
"to": "armaniyyah@gmail.com"
},
"phone": {
"from": null,
"to": "085161145097"
},
"base_url": {
"from": null,
"to": "http:\\/\\/127.0.0.1:8000\\/"
},
"logo": {
"from": null,
"to": "logo_20250726160307.png"
},
"background": {
"from": null,
"to": "background_20250726160307.jpg"
},
"updated_by": {
"from": "unknown",
"to": "admin"
},
"updated_at": {
"from": null,
"to": "2025-07-26 16:03:07"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 16:03:07',
                'updated_at' => '2025-07-26 16:03:07',
            ),
            55 => 
            array (
                'id' => 56,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '9',
                'changes' => '{
"url": {
"from": "users\\/data",
"to": "\\/users\\/data"
},
"parent_id": {
"from": 3,
"to": null
},
"updated_by": {
"from": "unknown",
"to": "admin"
},
"updated_at": {
"from": "2025-07-26T12:22:38.000000Z",
"to": "2025-07-26 16:15:27"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 16:15:27',
                'updated_at' => '2025-07-26 16:15:27',
            ),
            56 => 
            array (
                'id' => 57,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '9',
                'changes' => '{
"parent_id": {
"from": null,
"to": "8"
},
"updated_at": {
"from": "2025-07-26T16:15:27.000000Z",
"to": "2025-07-26 16:16:35"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 16:16:35',
                'updated_at' => '2025-07-26 16:16:35',
            ),
            57 => 
            array (
                'id' => 58,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '9',
                'changes' => '{
"parent_id": {
"from": 8,
"to": "9"
},
"updated_at": {
"from": "2025-07-26T16:16:35.000000Z",
"to": "2025-07-26 16:17:07"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 16:17:07',
                'updated_at' => '2025-07-26 16:17:07',
            ),
            58 => 
            array (
                'id' => 59,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Tambah User',
                'model_type' => 'App\\Models\\User',
                'model_id' => '2',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 16:45:59',
                'updated_at' => '2025-07-26 16:45:59',
            ),
            59 => 
            array (
                'id' => 60,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update User',
                'model_type' => 'App\\Models\\User',
                'model_id' => '1',
                'changes' => '{
"role_id": {
"from": 1,
"to": "2"
},
"updated_at": {
"from": "2025-07-26T08:15:08.000000Z",
"to": "2025-07-26 16:54:14"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 16:54:14',
                'updated_at' => '2025-07-26 16:54:14',
            ),
            60 => 
            array (
                'id' => 61,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 16:54:45',
                'updated_at' => '2025-07-26 16:54:45',
            ),
            61 => 
            array (
                'id' => 62,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '2',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 16:55:25',
                'updated_at' => '2025-07-26 16:55:25',
            ),
            62 => 
            array (
                'id' => 63,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 16:56:41',
                'updated_at' => '2025-07-26 16:56:41',
            ),
            63 => 
            array (
                'id' => 64,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 16:56:46',
                'updated_at' => '2025-07-26 16:56:46',
            ),
            64 => 
            array (
                'id' => 65,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => '{
"updated_by": {
"from": "admin",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-26T13:28:50.000000Z",
"to": "2025-07-26 17:04:24"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 17:04:24',
                'updated_at' => '2025-07-26 17:04:24',
            ),
            65 => 
            array (
                'id' => 66,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 17:04:45',
                'updated_at' => '2025-07-26 17:04:45',
            ),
            66 => 
            array (
                'id' => 67,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 17:04:59',
                'updated_at' => '2025-07-26 17:04:59',
            ),
            67 => 
            array (
                'id' => 68,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 17:05:10',
                'updated_at' => '2025-07-26 17:05:10',
            ),
            68 => 
            array (
                'id' => 69,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 17:09:41',
                'updated_at' => '2025-07-26 17:09:41',
            ),
            69 => 
            array (
                'id' => 70,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 17:22:50',
                'updated_at' => '2025-07-26 17:22:50',
            ),
            70 => 
            array (
                'id' => 71,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-26 17:23:47',
                'updated_at' => '2025-07-26 17:23:47',
            ),
            71 => 
            array (
                'id' => 72,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 03:15:42',
                'updated_at' => '2025-07-27 03:15:42',
            ),
            72 => 
            array (
                'id' => 73,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 03:16:13',
                'updated_at' => '2025-07-27 03:16:13',
            ),
            73 => 
            array (
                'id' => 74,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 03:16:18',
                'updated_at' => '2025-07-27 03:16:18',
            ),
            74 => 
            array (
                'id' => 75,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 03:16:38',
                'updated_at' => '2025-07-27 03:16:38',
            ),
            75 => 
            array (
                'id' => 76,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 03:16:53',
                'updated_at' => '2025-07-27 03:16:53',
            ),
            76 => 
            array (
                'id' => 77,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update User',
                'model_type' => 'App\\Models\\User',
                'model_id' => '2',
                'changes' => '{
"username": {
"from": "rifqimunawar",
"to": "rifqimunawar"
},
"updated_at": {
"from": "2025-07-27T03:57:25.000000Z",
"to": "2025-07-27 03:57:25"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 03:57:25',
                'updated_at' => '2025-07-27 03:57:25',
            ),
            77 => 
            array (
                'id' => 78,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 04:18:19',
                'updated_at' => '2025-07-27 04:18:19',
            ),
            78 => 
            array (
                'id' => 79,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 04:18:34',
                'updated_at' => '2025-07-27 04:18:34',
            ),
            79 => 
            array (
                'id' => 80,
                'user_id' => 2,
                'username' => 'rifqimunawar',
                'activity' => 'Update User',
                'model_type' => 'App\\Models\\User',
                'model_id' => '2',
                'changes' => '{
"img": {
"from": "img_20250727042013.jpg",
"to": "img_20250727042013.jpg"
},
"updated_at": {
"from": "2025-07-27T04:20:13.000000Z",
"to": "2025-07-27 04:20:13"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 04:20:13',
                'updated_at' => '2025-07-27 04:20:13',
            ),
            80 => 
            array (
                'id' => 81,
                'user_id' => 2,
                'username' => 'rifqimunawar',
                'activity' => 'Update User',
                'model_type' => 'App\\Models\\User',
                'model_id' => '2',
                'changes' => '{
"img": {
"from": "profile_rifqimunawar20250727042932.jpg",
"to": "profile_rifqimunawar20250727042932.jpg"
},
"updated_at": {
"from": "2025-07-27T04:29:32.000000Z",
"to": "2025-07-27 04:29:32"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 04:29:32',
                'updated_at' => '2025-07-27 04:29:32',
            ),
            81 => 
            array (
                'id' => 82,
                'user_id' => 2,
                'username' => 'rifqimunawar',
                'activity' => 'Update Profile User',
                'model_type' => 'App\\Models\\User',
                'model_id' => '2',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 04:42:18',
                'updated_at' => '2025-07-27 04:42:18',
            ),
            82 => 
            array (
                'id' => 83,
                'user_id' => 2,
                'username' => 'rifqimunawar',
                'activity' => 'Update settings',
                'model_type' => 'Modules\\Settings\\Models\\settings',
                'model_id' => '1',
                'changes' => '{
"logo": {
"from": "logo_20250726160307.png",
"to": "logo_20250727044610.png"
},
"updated_by": {
"from": "admin",
"to": "rifqimunawar"
},
"updated_at": {
"from": "2025-07-26T16:03:07.000000Z",
"to": "2025-07-27 04:46:10"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 04:46:10',
                'updated_at' => '2025-07-27 04:46:10',
            ),
            83 => 
            array (
                'id' => 84,
                'user_id' => 2,
                'username' => 'rifqimunawar',
                'activity' => 'Update settings',
                'model_type' => 'Modules\\Settings\\Models\\settings',
                'model_id' => '1',
                'changes' => '{
"name": {
"from": "Armaniyyah",
"to": "ARMANIYYAH"
},
"updated_at": {
"from": "2025-07-27T04:46:10.000000Z",
"to": "2025-07-27 04:56:01"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 04:56:01',
                'updated_at' => '2025-07-27 04:56:01',
            ),
            84 => 
            array (
                'id' => 85,
                'user_id' => 2,
                'username' => 'rifqimunawar',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 05:59:12',
                'updated_at' => '2025-07-27 05:59:12',
            ),
            85 => 
            array (
                'id' => 86,
                'user_id' => 2,
                'username' => 'rifqimunawar',
                'activity' => 'Update Profile User',
                'model_type' => 'App\\Models\\User',
                'model_id' => '2',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 05:59:18',
                'updated_at' => '2025-07-27 05:59:18',
            ),
            86 => 
            array (
                'id' => 87,
                'user_id' => 2,
                'username' => 'rifqimunawar',
                'activity' => 'Update User',
                'model_type' => 'App\\Models\\User',
                'model_id' => '2',
                'changes' => '{
"username": {
"from": "rifqimunawar",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-27T05:59:18.000000Z",
"to": "2025-07-27 05:59:56"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 05:59:56',
                'updated_at' => '2025-07-27 05:59:56',
            ),
            87 => 
            array (
                'id' => 88,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update User',
                'model_type' => 'App\\Models\\User',
                'model_id' => '1',
                'changes' => '{
"name": {
"from": null,
"to": "Administrator"
},
"email": {
"from": "beatty.joseph@example.com",
"to": "admin@gmail.com"
},
"updated_at": {
"from": "2025-07-26T16:54:14.000000Z",
"to": "2025-07-27 06:00:15"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 06:00:15',
                'updated_at' => '2025-07-27 06:00:15',
            ),
            88 => 
            array (
                'id' => 89,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 06:35:40',
                'updated_at' => '2025-07-27 06:35:40',
            ),
            89 => 
            array (
                'id' => 90,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Jenjang',
                'model_type' => 'Modules\\Master\\Models\\Jenjang',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 06:39:02',
                'updated_at' => '2025-07-27 06:39:02',
            ),
            90 => 
            array (
                'id' => 91,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Jenjang',
                'model_type' => 'Modules\\Master\\Models\\Jenjang',
                'model_id' => '1',
                'changes' => '{
"nama_jenjang": {
"from": "SD",
"to": "SD Update"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-27T06:39:02.000000Z",
"to": "2025-07-27 06:43:32"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 06:43:32',
                'updated_at' => '2025-07-27 06:43:32',
            ),
            91 => 
            array (
                'id' => 92,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Jenjang',
                'model_type' => 'Modules\\Master\\Models\\Jenjang',
                'model_id' => '1',
                'changes' => '{
"nama_jenjang": {
"from": "SD Update",
"to": "SD"
},
"updated_at": {
"from": "2025-07-27T06:43:32.000000Z",
"to": "2025-07-27 06:43:39"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 06:43:39',
                'updated_at' => '2025-07-27 06:43:39',
            ),
            92 => 
            array (
                'id' => 93,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus Jenjang',
                'model_type' => 'Modules\\Master\\Models\\Jenjang',
                'model_id' => '1',
                'changes' => '{
"id": 1,
"uuid": "18bd834a-efc9-4265-b74a-ce4331d4a217",
"nama_jenjang": "SD",
"created_by": "rifqi",
"updated_by": "rifqi",
"deleted_by": "rifqi",
"deleted_at": "2025-07-27T06:43:43.000000Z",
"created_at": "2025-07-27T06:39:02.000000Z",
"updated_at": "2025-07-27T06:43:43.000000Z"
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 06:43:43',
                'updated_at' => '2025-07-27 06:43:43',
            ),
            93 => 
            array (
                'id' => 94,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Jenjang',
                'model_type' => 'Modules\\Master\\Models\\Jenjang',
                'model_id' => '2',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 06:44:35',
                'updated_at' => '2025-07-27 06:44:35',
            ),
            94 => 
            array (
                'id' => 95,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Jenjang',
                'model_type' => 'Modules\\Master\\Models\\Jenjang',
                'model_id' => '3',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 06:44:43',
                'updated_at' => '2025-07-27 06:44:43',
            ),
            95 => 
            array (
                'id' => 96,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Jenjang',
                'model_type' => 'Modules\\Master\\Models\\Jenjang',
                'model_id' => '4',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 06:44:50',
                'updated_at' => '2025-07-27 06:44:50',
            ),
            96 => 
            array (
                'id' => 97,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah TahunAjar',
                'model_type' => 'Modules\\Master\\Models\\TahunAjar',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 06:57:05',
                'updated_at' => '2025-07-27 06:57:05',
            ),
            97 => 
            array (
                'id' => 98,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '2',
                'changes' => '{
"updated_by": {
"from": "admin",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-26T13:29:18.000000Z",
"to": "2025-07-27 07:38:08"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 07:38:08',
                'updated_at' => '2025-07-27 07:38:08',
            ),
            98 => 
            array (
                'id' => 99,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 07:38:30',
                'updated_at' => '2025-07-27 07:38:30',
            ),
            99 => 
            array (
                'id' => 100,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Update settings',
                'model_type' => 'Modules\\Settings\\Models\\settings',
                'model_id' => '1',
                'changes' => '{
"updated_by": {
"from": "rifqimunawar",
"to": "admin"
},
"updated_at": {
"from": "2025-07-27T04:56:01.000000Z",
"to": "2025-07-27 07:43:41"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 07:43:41',
                'updated_at' => '2025-07-27 07:43:41',
            ),
            100 => 
            array (
                'id' => 101,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 07:45:50',
                'updated_at' => '2025-07-27 07:45:50',
            ),
            101 => 
            array (
                'id' => 102,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 07:45:55',
                'updated_at' => '2025-07-27 07:45:55',
            ),
            102 => 
            array (
                'id' => 103,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 07:55:08',
                'updated_at' => '2025-07-27 07:55:08',
            ),
            103 => 
            array (
                'id' => 104,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Hapus Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '1',
                'changes' => '{
"id": 1,
"title": "Dashboard",
"url": "\\/dashboard",
"icon": "<i class=\\"fa fa-laptop\\"><\\/i>",
"caret": 0,
"is_aktif": "on",
"parent_id": null,
"created_by": "admin",
"updated_by": "admin",
"deleted_by": "Administrator",
"deleted_at": "2025-07-27T07:55:18.000000Z",
"created_at": "2025-07-25T12:04:14.000000Z",
"updated_at": "2025-07-27T07:55:18.000000Z"
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 07:55:18',
                'updated_at' => '2025-07-27 07:55:18',
            ),
            104 => 
            array (
                'id' => 105,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Percobaan Hapus Tanpa Akses di Menu: ',
                'model_type' => 'Akses',
                'model_id' => '0',
                'changes' => '{
"akses": "Ditolak",
"url": "\\/settings\\/menu"
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 07:58:20',
                'updated_at' => '2025-07-27 07:58:20',
            ),
            105 => 
            array (
                'id' => 106,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Percobaan Hapus Tanpa Akses di Menu: ',
                'model_type' => 'Akses',
                'model_id' => '0',
                'changes' => '{
"akses": "Ditolak",
"url": "\\/users\\/data"
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 08:03:07',
                'updated_at' => '2025-07-27 08:03:07',
            ),
            106 => 
            array (
                'id' => 107,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Percobaan Update Tanpa Akses di Menu: ',
                'model_type' => 'Akses',
                'model_id' => '0',
                'changes' => '{
"akses": "Ditolak",
"url": "\\/users\\/data"
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 08:03:53',
                'updated_at' => '2025-07-27 08:03:53',
            ),
            107 => 
            array (
                'id' => 108,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Percobaan Update Tanpa Akses di Menu: User Data_/users/data',
                'model_type' => 'Akses',
                'model_id' => '0',
                'changes' => '{
"akses": "Ditolak",
"url": "\\/users\\/data"
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 08:07:33',
                'updated_at' => '2025-07-27 08:07:33',
            ),
            108 => 
            array (
                'id' => 109,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Percobaan Hapus Tanpa Akses di Menu: User Data_/users/data',
                'model_type' => 'Akses',
                'model_id' => '0',
                'changes' => '{
"akses": "Ditolak",
"url": "\\/users\\/data"
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 08:07:39',
                'updated_at' => '2025-07-27 08:07:39',
            ),
            109 => 
            array (
                'id' => 110,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 08:09:22',
                'updated_at' => '2025-07-27 08:09:22',
            ),
            110 => 
            array (
                'id' => 111,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 10:30:48',
                'updated_at' => '2025-07-27 10:30:48',
            ),
            111 => 
            array (
                'id' => 112,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Percobaan Update Tanpa Akses di Menu: Jurusan_/master/jurusan',
                'model_type' => 'Akses',
                'model_id' => '0',
                'changes' => '{
"akses": "Ditolak",
"url": "\\/master\\/jurusan"
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 10:31:05',
                'updated_at' => '2025-07-27 10:31:05',
            ),
            112 => 
            array (
                'id' => 113,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 10:31:09',
                'updated_at' => '2025-07-27 10:31:09',
            ),
            113 => 
            array (
                'id' => 114,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 10:31:13',
                'updated_at' => '2025-07-27 10:31:13',
            ),
            114 => 
            array (
                'id' => 115,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Jurusan',
                'model_type' => 'Modules\\Master\\Models\\Jurusan',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 10:31:20',
                'updated_at' => '2025-07-27 10:31:20',
            ),
            115 => 
            array (
                'id' => 116,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Jurusan',
                'model_type' => 'Modules\\Master\\Models\\Jurusan',
                'model_id' => '1',
                'changes' => '{
"jurusan": {
"from": "Teknik Informatika",
"to": "Sastra Ekonomi"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-27T10:31:20.000000Z",
"to": "2025-07-27 10:31:39"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 10:31:39',
                'updated_at' => '2025-07-27 10:31:39',
            ),
            116 => 
            array (
                'id' => 117,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 10:33:56',
                'updated_at' => '2025-07-27 10:33:56',
            ),
            117 => 
            array (
                'id' => 118,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '16',
                'changes' => '{
"url": {
"from": "master\\/rekening",
"to": "\\/master\\/rekening"
},
"parent_id": {
"from": 11,
"to": null
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-26T14:01:29.000000Z",
"to": "2025-07-27 10:37:17"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 10:37:17',
                'updated_at' => '2025-07-27 10:37:17',
            ),
            118 => 
            array (
                'id' => 119,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '16',
                'changes' => '{
"parent_id": {
"from": null,
"to": "9"
},
"updated_at": {
"from": "2025-07-27T10:37:17.000000Z",
"to": "2025-07-27 10:38:00"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 10:38:00',
                'updated_at' => '2025-07-27 10:38:00',
            ),
            119 => 
            array (
                'id' => 120,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Kelas',
                'model_type' => 'Modules\\Master\\Models\\Kelas',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 10:56:10',
                'updated_at' => '2025-07-27 10:56:10',
            ),
            120 => 
            array (
                'id' => 121,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Kelas',
                'model_type' => 'Modules\\Master\\Models\\Kelas',
                'model_id' => '2',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 10:56:30',
                'updated_at' => '2025-07-27 10:56:30',
            ),
            121 => 
            array (
                'id' => 122,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Kelas',
                'model_type' => 'Modules\\Master\\Models\\Kelas',
                'model_id' => '1',
                'changes' => '{
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-27T10:56:10.000000Z",
"to": "2025-07-27 11:01:09"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 11:01:09',
                'updated_at' => '2025-07-27 11:01:09',
            ),
            122 => 
            array (
                'id' => 123,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Kelas',
                'model_type' => 'Modules\\Master\\Models\\Kelas',
                'model_id' => '2',
                'changes' => '{
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-27T10:56:30.000000Z",
"to": "2025-07-27 11:01:41"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 11:01:41',
                'updated_at' => '2025-07-27 11:01:41',
            ),
            123 => 
            array (
                'id' => 124,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 11:03:06',
                'updated_at' => '2025-07-27 11:03:06',
            ),
            124 => 
            array (
                'id' => 125,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 11:04:56',
                'updated_at' => '2025-07-27 11:04:56',
            ),
            125 => 
            array (
                'id' => 126,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Kelas',
                'model_type' => 'Modules\\Master\\Models\\Kelas',
                'model_id' => '2',
                'changes' => '{
"jenjang_id": {
"from": null,
"to": "2"
},
"updated_at": {
"from": "2025-07-27T11:01:41.000000Z",
"to": "2025-07-27 11:05:04"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 11:05:04',
                'updated_at' => '2025-07-27 11:05:04',
            ),
            126 => 
            array (
                'id' => 127,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Rekening',
                'model_type' => 'Modules\\Master\\Models\\Rekening',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 11:06:00',
                'updated_at' => '2025-07-27 11:06:00',
            ),
            127 => 
            array (
                'id' => 128,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Rekening',
                'model_type' => 'Modules\\Master\\Models\\Rekening',
                'model_id' => '2',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 11:06:15',
                'updated_at' => '2025-07-27 11:06:15',
            ),
            128 => 
            array (
                'id' => 129,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Rekening',
                'model_type' => 'Modules\\Master\\Models\\Rekening',
                'model_id' => '2',
                'changes' => '{
"rekening": {
"from": "BRI",
"to": "BRI Update"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-27T11:06:15.000000Z",
"to": "2025-07-27 11:06:26"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 11:06:26',
                'updated_at' => '2025-07-27 11:06:26',
            ),
            129 => 
            array (
                'id' => 130,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus Rekening',
                'model_type' => 'Modules\\Master\\Models\\Rekening',
                'model_id' => '2',
                'changes' => '{
"id": 2,
"uuid": "3453a5fc-ff3f-41e4-917e-88ac77ab9215",
"rekening": "BRI Update",
"created_by": "rifqi",
"updated_by": "rifqi",
"deleted_by": "rifqi",
"deleted_at": "2025-07-27T11:06:30.000000Z",
"created_at": "2025-07-27T11:06:15.000000Z",
"updated_at": "2025-07-27T11:06:30.000000Z"
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 11:06:30',
                'updated_at' => '2025-07-27 11:06:30',
            ),
            130 => 
            array (
                'id' => 131,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 14:33:10',
                'updated_at' => '2025-07-27 14:33:10',
            ),
            131 => 
            array (
                'id' => 132,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '20',
                'changes' => '{
"title": {
"from": "Pindah Masuk",
"to": "Siswa Pindahan"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-26T14:25:14.000000Z",
"to": "2025-07-27 14:45:31"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 14:45:31',
                'updated_at' => '2025-07-27 14:45:31',
            ),
            132 => 
            array (
                'id' => 133,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-12 09:26:08',
                'updated_at' => '2025-09-12 09:26:08',
            ),
            133 => 
            array (
                'id' => 134,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-12 09:28:41',
                'updated_at' => '2025-09-12 09:28:41',
            ),
            134 => 
            array (
                'id' => 135,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-12 09:28:46',
                'updated_at' => '2025-09-12 09:28:46',
            ),
            135 => 
            array (
                'id' => 136,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-12 09:32:32',
                'updated_at' => '2025-09-12 09:32:32',
            ),
            136 => 
            array (
                'id' => 137,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-09-29 12:06:19',
                'updated_at' => '2025-09-29 12:06:19',
            ),
            137 => 
            array (
                'id' => 138,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 09:50:18',
                'updated_at' => '2025-10-05 09:50:18',
            ),
            138 => 
            array (
                'id' => 139,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'Percobaan Update Tanpa Akses di Menu: Role Management_/settings/role',
                'model_type' => 'Akses',
                'model_id' => '0',
                'changes' => '{
"akses": "Ditolak",
"url": "\\/settings\\/role"
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 09:52:16',
                'updated_at' => '2025-10-05 09:52:16',
            ),
            139 => 
            array (
                'id' => 140,
                'user_id' => 1,
                'username' => 'admin',
                'activity' => 'logout',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 09:52:41',
                'updated_at' => '2025-10-05 09:52:41',
            ),
            140 => 
            array (
                'id' => 141,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 09:52:45',
                'updated_at' => '2025-10-05 09:52:45',
            ),
            141 => 
            array (
                'id' => 142,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '2',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 09:52:54',
                'updated_at' => '2025-10-05 09:52:54',
            ),
            142 => 
            array (
                'id' => 143,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update settings',
                'model_type' => 'Modules\\Settings\\Models\\settings',
                'model_id' => '1',
                'changes' => '{
"name": {
"from": "ARMANIYYAH",
"to": "PMII KOTA BANDUNG"
},
"updated_by": {
"from": "admin",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-27T07:43:41.000000Z",
"to": "2025-10-05 09:54:46"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 09:54:46',
                'updated_at' => '2025-10-05 09:54:46',
            ),
            143 => 
            array (
                'id' => 144,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update settings',
                'model_type' => 'Modules\\Settings\\Models\\settings',
                'model_id' => '1',
                'changes' => '{
"name": {
"from": "PMII KOTA BANDUNG",
"to": "PMII BANDUNG"
},
"updated_at": {
"from": "2025-10-05T09:54:46.000000Z",
"to": "2025-10-05 09:54:55"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 09:54:55',
                'updated_at' => '2025-10-05 09:54:55',
            ),
            144 => 
            array (
                'id' => 145,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update settings',
                'model_type' => 'Modules\\Settings\\Models\\settings',
                'model_id' => '1',
                'changes' => '{
"name": {
"from": "PMII BANDUNG",
"to": "PMII"
},
"updated_at": {
"from": "2025-10-05T09:54:55.000000Z",
"to": "2025-10-05 09:55:03"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 09:55:03',
                'updated_at' => '2025-10-05 09:55:03',
            ),
            145 => 
            array (
                'id' => 146,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update settings',
                'model_type' => 'Modules\\Settings\\Models\\settings',
                'model_id' => '1',
                'changes' => '{
"logo": {
"from": "logo_20250727044610.png",
"to": "logo_20251005095607.png"
},
"updated_at": {
"from": "2025-10-05T09:55:03.000000Z",
"to": "2025-10-05 09:56:07"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 09:56:07',
                'updated_at' => '2025-10-05 09:56:07',
            ),
            146 => 
            array (
                'id' => 147,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '2',
                'changes' => '{
"role_name": {
"from": "Staff Keuangan",
"to": "Anggota Kader"
},
"updated_at": {
"from": "2025-07-27T07:38:08.000000Z",
"to": "2025-10-05 10:04:05"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:04:05',
                'updated_at' => '2025-10-05 10:04:05',
            ),
            147 => 
            array (
                'id' => 148,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '3',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:04:17',
                'updated_at' => '2025-10-05 10:04:17',
            ),
            148 => 
            array (
                'id' => 149,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '4',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:04:27',
                'updated_at' => '2025-10-05 10:04:27',
            ),
            149 => 
            array (
                'id' => 150,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '4',
                'changes' => '{
"role_name": {
"from": "Pengurus Cabang",
"to": "Pengurus Komisariat"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-10-05T10:04:27.000000Z",
"to": "2025-10-05 10:04:37"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:04:37',
                'updated_at' => '2025-10-05 10:04:37',
            ),
            150 => 
            array (
                'id' => 151,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '5',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:04:47',
                'updated_at' => '2025-10-05 10:04:47',
            ),
            151 => 
            array (
                'id' => 152,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:15:08',
                'updated_at' => '2025-10-05 10:15:08',
            ),
            152 => 
            array (
                'id' => 153,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update User',
                'model_type' => 'App\\Models\\User',
                'model_id' => '1',
                'changes' => '{
"name": {
"from": "Administrator",
"to": "Damar"
},
"username": {
"from": "admin",
"to": "damar"
},
"email": {
"from": "admin@gmail.com",
"to": "damar@gmail.com"
},
"password": {
"from": "$2y$12$thoIWdW2R27\\/PLRHG6t9V.DwsrL\\/bla3Asd6f9VRwx7OiZ0qHNwJK",
"to": "$2y$12$sx9IAwneK9O1eXcO0f68GeZysefEgET1HOlDFxeSM\\/.6xki7NLN1O"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-27T06:00:15.000000Z",
"to": "2025-10-05 10:16:06"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:16:06',
                'updated_at' => '2025-10-05 10:16:06',
            ),
            153 => 
            array (
                'id' => 154,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah User',
                'model_type' => 'App\\Models\\User',
                'model_id' => '3',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:17:04',
                'updated_at' => '2025-10-05 10:17:04',
            ),
            154 => 
            array (
                'id' => 155,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah User',
                'model_type' => 'App\\Models\\User',
                'model_id' => '4',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:17:45',
                'updated_at' => '2025-10-05 10:17:45',
            ),
            155 => 
            array (
                'id' => 156,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah User',
                'model_type' => 'App\\Models\\User',
                'model_id' => '5',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:18:49',
                'updated_at' => '2025-10-05 10:18:49',
            ),
            156 => 
            array (
                'id' => 157,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => '{
"role_name": {
"from": "System Adminstrator ( IT )",
"to": "IT PMII Cabang"
},
"updated_at": {
"from": "2025-07-26T17:04:24.000000Z",
"to": "2025-10-05 10:19:13"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:19:13',
                'updated_at' => '2025-10-05 10:19:13',
            ),
            157 => 
            array (
                'id' => 158,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '28',
                'changes' => '{
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-26T14:34:11.000000Z",
"to": "2025-10-05 10:20:10"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:20:10',
                'updated_at' => '2025-10-05 10:20:10',
            ),
            158 => 
            array (
                'id' => 159,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '12',
                'changes' => '{
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-26T12:27:58.000000Z",
"to": "2025-10-05 10:20:18"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:20:18',
                'updated_at' => '2025-10-05 10:20:18',
            ),
            159 => 
            array (
                'id' => 160,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '12',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:20:26',
                'updated_at' => '2025-10-05 10:20:26',
            ),
            160 => 
            array (
                'id' => 161,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '12',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:20:35',
                'updated_at' => '2025-10-05 10:20:35',
            ),
            161 => 
            array (
                'id' => 162,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '12',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:20:54',
                'updated_at' => '2025-10-05 10:20:54',
            ),
            162 => 
            array (
                'id' => 163,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '12',
                'changes' => '{
"is_aktif": {
"from": "on",
"to": "0"
},
"updated_at": {
"from": "2025-10-05T10:20:18.000000Z",
"to": "2025-10-05 10:24:07"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:24:07',
                'updated_at' => '2025-10-05 10:24:07',
            ),
            163 => 
            array (
                'id' => 164,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '1',
                'changes' => '{
"is_aktif": {
"from": "on",
"to": "1"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": null,
"to": "2025-10-05 10:24:14"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:24:14',
                'updated_at' => '2025-10-05 10:24:14',
            ),
            164 => 
            array (
                'id' => 165,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '2',
                'changes' => '{
"is_aktif": {
"from": "on",
"to": "1"
},
"updated_by": {
"from": "admin",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-26T12:17:57.000000Z",
"to": "2025-10-05 10:24:21"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:24:21',
                'updated_at' => '2025-10-05 10:24:21',
            ),
            165 => 
            array (
                'id' => 166,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '4',
                'changes' => '{
"is_aktif": {
"from": "on",
"to": "1"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-26T11:30:09.000000Z",
"to": "2025-10-05 10:24:29"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:24:29',
                'updated_at' => '2025-10-05 10:24:29',
            ),
            166 => 
            array (
                'id' => 167,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '5',
                'changes' => '{
"is_aktif": {
"from": "on",
"to": "1"
},
"updated_by": {
"from": "admin",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-26T12:35:27.000000Z",
"to": "2025-10-05 10:24:37"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:24:37',
                'updated_at' => '2025-10-05 10:24:37',
            ),
            167 => 
            array (
                'id' => 168,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '8',
                'changes' => '{
"is_aktif": {
"from": "on",
"to": "1"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-26T12:22:09.000000Z",
"to": "2025-10-05 10:24:44"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:24:44',
                'updated_at' => '2025-10-05 10:24:44',
            ),
            168 => 
            array (
                'id' => 169,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '3',
                'changes' => '{
"is_aktif": {
"from": "on",
"to": "1"
},
"updated_by": {
"from": "admin",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-26T12:20:15.000000Z",
"to": "2025-10-05 10:24:54"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:24:54',
                'updated_at' => '2025-10-05 10:24:54',
            ),
            169 => 
            array (
                'id' => 170,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '9',
                'changes' => '{
"is_aktif": {
"from": "on",
"to": "1"
},
"updated_by": {
"from": "admin",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-26T16:17:07.000000Z",
"to": "2025-10-05 10:25:05"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:25:05',
                'updated_at' => '2025-10-05 10:25:05',
            ),
            170 => 
            array (
                'id' => 171,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '9',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:25:14',
                'updated_at' => '2025-10-05 10:25:14',
            ),
            171 => 
            array (
                'id' => 172,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '10',
                'changes' => '{
"is_aktif": {
"from": "on",
"to": "1"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-26T12:23:15.000000Z",
"to": "2025-10-05 10:25:25"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:25:25',
                'updated_at' => '2025-10-05 10:25:25',
            ),
            172 => 
            array (
                'id' => 173,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '11',
                'changes' => '{
"is_aktif": {
"from": "on",
"to": "1"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-07-26T12:26:54.000000Z",
"to": "2025-10-05 10:25:32"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:25:32',
                'updated_at' => '2025-10-05 10:25:32',
            ),
            173 => 
            array (
                'id' => 174,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '31',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:26:22',
                'updated_at' => '2025-10-05 10:26:22',
            ),
            174 => 
            array (
                'id' => 175,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '31',
                'changes' => '{
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-10-05T10:26:22.000000Z",
"to": "2025-10-05 10:30:23"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:30:23',
                'updated_at' => '2025-10-05 10:30:23',
            ),
            175 => 
            array (
                'id' => 176,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:31:08',
                'updated_at' => '2025-10-05 10:31:08',
            ),
            176 => 
            array (
                'id' => 177,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '32',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:31:53',
                'updated_at' => '2025-10-05 10:31:53',
            ),
            177 => 
            array (
                'id' => 178,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '33',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:32:13',
                'updated_at' => '2025-10-05 10:32:13',
            ),
            178 => 
            array (
                'id' => 179,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '34',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:32:34',
                'updated_at' => '2025-10-05 10:32:34',
            ),
            179 => 
            array (
                'id' => 180,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '35',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:32:52',
                'updated_at' => '2025-10-05 10:32:52',
            ),
            180 => 
            array (
                'id' => 181,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '36',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:33:30',
                'updated_at' => '2025-10-05 10:33:30',
            ),
            181 => 
            array (
                'id' => 182,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '37',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:33:54',
                'updated_at' => '2025-10-05 10:33:54',
            ),
            182 => 
            array (
                'id' => 183,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '38',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:34:21',
                'updated_at' => '2025-10-05 10:34:21',
            ),
            183 => 
            array (
                'id' => 184,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '39',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:34:50',
                'updated_at' => '2025-10-05 10:34:50',
            ),
            184 => 
            array (
                'id' => 185,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '40',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:35:19',
                'updated_at' => '2025-10-05 10:35:19',
            ),
            185 => 
            array (
                'id' => 186,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '41',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:36:05',
                'updated_at' => '2025-10-05 10:36:05',
            ),
            186 => 
            array (
                'id' => 187,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '42',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:36:37',
                'updated_at' => '2025-10-05 10:36:37',
            ),
            187 => 
            array (
                'id' => 188,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:36:53',
                'updated_at' => '2025-10-05 10:36:53',
            ),
            188 => 
            array (
                'id' => 189,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '32',
                'changes' => '{
"icon": {
"from": null,
"to": "<i class=\\"fa-solid fa-battery-half\\"><\\/i>"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-10-05T10:31:53.000000Z",
"to": "2025-10-05 10:38:22"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:38:22',
                'updated_at' => '2025-10-05 10:38:22',
            ),
            189 => 
            array (
                'id' => 190,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '34',
                'changes' => '{
"icon": {
"from": null,
"to": "<i class=\\"fa-brands fa-pagelines\\"><\\/i>"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-10-05T10:32:33.000000Z",
"to": "2025-10-05 10:39:14"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:39:14',
                'updated_at' => '2025-10-05 10:39:14',
            ),
            190 => 
            array (
                'id' => 191,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '32',
                'changes' => '{
"icon": {
"from": "<i class=\\"fa-solid fa-battery-half\\"><\\/i>",
"to": "<i class=\\"fa-solid fa-tree\\"><\\/i>"
},
"updated_at": {
"from": "2025-10-05T10:38:22.000000Z",
"to": "2025-10-05 10:39:43"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:39:43',
                'updated_at' => '2025-10-05 10:39:43',
            ),
            191 => 
            array (
                'id' => 192,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '36',
                'changes' => '{
"icon": {
"from": null,
"to": "<i class=\\"fa-solid fa-book\\"><\\/i>"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-10-05T10:33:30.000000Z",
"to": "2025-10-05 10:40:26"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:40:26',
                'updated_at' => '2025-10-05 10:40:26',
            ),
            192 => 
            array (
                'id' => 193,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '37',
                'changes' => '{
"icon": {
"from": null,
"to": "<i class=\\"fa-brands fa-blogger\\"><\\/i>"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-10-05T10:33:54.000000Z",
"to": "2025-10-05 10:41:00"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:41:00',
                'updated_at' => '2025-10-05 10:41:00',
            ),
            193 => 
            array (
                'id' => 194,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '43',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:42:02',
                'updated_at' => '2025-10-05 10:42:02',
            ),
            194 => 
            array (
                'id' => 195,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '44',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:42:28',
                'updated_at' => '2025-10-05 10:42:28',
            ),
            195 => 
            array (
                'id' => 196,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '41',
                'changes' => '{
"icon": {
"from": "<i class=\\"fa-solid fa-book\\"><\\/i>",
"to": "<i class=\\"fa-regular fa-clipboard\\"><\\/i>"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-10-05T10:36:05.000000Z",
"to": "2025-10-05 10:45:45"
}
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 10:45:45',
                'updated_at' => '2025-10-05 10:45:45',
            ),
            196 => 
            array (
                'id' => 197,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 11:01:35',
                'updated_at' => '2025-10-05 11:01:35',
            ),
            197 => 
            array (
                'id' => 198,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 11:01:37',
                'updated_at' => '2025-10-05 11:01:37',
            ),
            198 => 
            array (
                'id' => 199,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 11:01:38',
                'updated_at' => '2025-10-05 11:01:38',
            ),
            199 => 
            array (
                'id' => 200,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 11:01:40',
                'updated_at' => '2025-10-05 11:01:40',
            ),
            200 => 
            array (
                'id' => 201,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 18:28:31',
                'updated_at' => '2025-10-05 18:28:31',
            ),
            201 => 
            array (
                'id' => 202,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 18:54:12',
                'updated_at' => '2025-10-05 18:54:12',
            ),
            202 => 
            array (
                'id' => 203,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '31',
                'changes' => '{
"url": {
"from": "\\/master\\/kaderisasi",
"to": "\\/master\\/level-kaderisasi"
},
"updated_at": {
"from": "2025-10-05T10:30:23.000000Z",
"to": "2025-10-05 18:54:58"
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 18:54:58',
                'updated_at' => '2025-10-05 18:54:58',
            ),
            203 => 
            array (
                'id' => 204,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah LevelKaderisasi',
                'model_type' => 'Modules\\Master\\Models\\LevelKaderisasi',
                'model_id' => '1',
                'changes' => '{
"level_kaderisasi": {
"from": null,
"to": "Pra Mapaba"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "31618bf7-c090-4cfa-a3b8-2095cda86627"
},
"updated_at": {
"from": null,
"to": "2025-10-05 18:55:14"
},
"created_at": {
"from": null,
"to": "2025-10-05 18:55:14"
},
"id": {
"from": null,
"to": 1
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/level-kaderisasi/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 18:55:14',
                'updated_at' => '2025-10-05 18:55:14',
            ),
            204 => 
            array (
                'id' => 205,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update LevelKaderisasi',
                'model_type' => 'Modules\\Master\\Models\\LevelKaderisasi',
                'model_id' => '1',
                'changes' => '{
"level_kaderisasi": {
"from": "Pra Mapaba",
"to": "Pra Mapaba Update"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-10-05T18:55:14.000000Z",
"to": "2025-10-05 18:57:52"
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/level-kaderisasi/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 18:57:52',
                'updated_at' => '2025-10-05 18:57:52',
            ),
            205 => 
            array (
                'id' => 206,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah LevelKaderisasi',
                'model_type' => 'Modules\\Master\\Models\\LevelKaderisasi',
                'model_id' => '2',
                'changes' => '{
"level_kaderisasi": {
"from": null,
"to": "Pra Mapaba"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "a6189824-02d5-439f-8f32-f4f2b4725a3c"
},
"updated_at": {
"from": null,
"to": "2025-10-05 18:58:17"
},
"created_at": {
"from": null,
"to": "2025-10-05 18:58:17"
},
"id": {
"from": null,
"to": 2
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/level-kaderisasi/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 18:58:17',
                'updated_at' => '2025-10-05 18:58:17',
            ),
            206 => 
            array (
                'id' => 207,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus LevelKaderisasi',
                'model_type' => 'Modules\\Master\\Models\\LevelKaderisasi',
                'model_id' => '1',
                'changes' => '{
"id": 1,
"uuid": "31618bf7-c090-4cfa-a3b8-2095cda86627",
"level_kaderisasi": "Pra Mapaba Update",
"created_by": "rifqi",
"updated_by": "rifqi",
"deleted_by": "rifqi",
"deleted_at": "2025-10-05T18:59:08.000000Z",
"created_at": "2025-10-05T18:55:14.000000Z",
"updated_at": "2025-10-05T18:59:08.000000Z"
}',
                'url_access' => 'http://127.0.0.1:8000/master/level-kaderisasi/1/del',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 18:59:09',
                'updated_at' => '2025-10-05 18:59:09',
            ),
            207 => 
            array (
                'id' => 208,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah LevelKaderisasi',
                'model_type' => 'Modules\\Master\\Models\\LevelKaderisasi',
                'model_id' => '3',
                'changes' => '{
"level_kaderisasi": {
"from": null,
"to": "Mapaba"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "c333feb5-f8e2-465a-ada2-6957151fc560"
},
"updated_at": {
"from": null,
"to": "2025-10-05 18:59:20"
},
"created_at": {
"from": null,
"to": "2025-10-05 18:59:20"
},
"id": {
"from": null,
"to": 3
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/level-kaderisasi/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 18:59:20',
                'updated_at' => '2025-10-05 18:59:20',
            ),
            208 => 
            array (
                'id' => 209,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah LevelKaderisasi',
                'model_type' => 'Modules\\Master\\Models\\LevelKaderisasi',
                'model_id' => '4',
                'changes' => '{
"level_kaderisasi": {
"from": null,
"to": "PKD"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "9998e347-9d40-4f64-96bb-48dbb5e06e5a"
},
"updated_at": {
"from": null,
"to": "2025-10-05 18:59:28"
},
"created_at": {
"from": null,
"to": "2025-10-05 18:59:28"
},
"id": {
"from": null,
"to": 4
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/level-kaderisasi/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 18:59:28',
                'updated_at' => '2025-10-05 18:59:28',
            ),
            209 => 
            array (
                'id' => 210,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah LevelKaderisasi',
                'model_type' => 'Modules\\Master\\Models\\LevelKaderisasi',
                'model_id' => '5',
                'changes' => '{
"level_kaderisasi": {
"from": null,
"to": "PKL"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "ee8f584c-8de9-445c-97cf-3dec234b73d7"
},
"updated_at": {
"from": null,
"to": "2025-10-05 18:59:36"
},
"created_at": {
"from": null,
"to": "2025-10-05 18:59:36"
},
"id": {
"from": null,
"to": 5
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/level-kaderisasi/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 18:59:36',
                'updated_at' => '2025-10-05 18:59:36',
            ),
            210 => 
            array (
                'id' => 211,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah LevelKaderisasi',
                'model_type' => 'Modules\\Master\\Models\\LevelKaderisasi',
                'model_id' => '6',
                'changes' => '{
"level_kaderisasi": {
"from": null,
"to": "PKN"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "d163bb8f-8938-463f-83a0-757281cf5f71"
},
"updated_at": {
"from": null,
"to": "2025-10-05 18:59:43"
},
"created_at": {
"from": null,
"to": "2025-10-05 18:59:43"
},
"id": {
"from": null,
"to": 6
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/level-kaderisasi/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 18:59:43',
                'updated_at' => '2025-10-05 18:59:43',
            ),
            211 => 
            array (
                'id' => 212,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '33',
                'changes' => '{
"title": {
"from": "Data Komisariat",
"to": "Komisariat"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-10-05T10:32:13.000000Z",
"to": "2025-10-05 19:16:01"
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 19:16:01',
                'updated_at' => '2025-10-05 19:16:01',
            ),
            212 => 
            array (
                'id' => 213,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '32',
                'changes' => '{
"parent_id": {
"from": null,
"to": "11"
},
"updated_at": {
"from": "2025-10-05T10:39:43.000000Z",
"to": "2025-10-05 19:35:28"
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 19:35:28',
                'updated_at' => '2025-10-05 19:35:28',
            ),
            213 => 
            array (
                'id' => 214,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '42',
                'changes' => '{
"id": 42,
"title": "Agenda",
"url": "\\/laporan\\/agenda",
"icon": null,
"caret": 0,
"is_aktif": 1,
"parent_id": 41,
"created_by": "rifqi",
"updated_by": "unknown",
"deleted_by": "Rifqi Munawar",
"deleted_at": "2025-10-05T20:33:00.000000Z",
"created_at": "2025-10-05T10:36:37.000000Z",
"updated_at": "2025-10-05T20:33:00.000000Z"
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/42/del',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:33:00',
                'updated_at' => '2025-10-05 20:33:00',
            ),
            214 => 
            array (
                'id' => 215,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '12',
                'changes' => '{
"id": 12,
"title": "Jenjang",
"url": "\\/master\\/jenjang",
"icon": null,
"caret": 0,
"is_aktif": 0,
"parent_id": 11,
"created_by": "admin",
"updated_by": "rifqi",
"deleted_by": "Rifqi Munawar",
"deleted_at": "2025-10-05T20:33:13.000000Z",
"created_at": "2025-07-26T12:27:58.000000Z",
"updated_at": "2025-10-05T20:33:13.000000Z"
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/12/del',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:33:13',
                'updated_at' => '2025-10-05 20:33:13',
            ),
            215 => 
            array (
                'id' => 216,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '13',
                'changes' => '{
"id": 13,
"title": "Tahun Ajaran",
"url": "\\/master\\/tahun_ajar",
"icon": null,
"caret": 0,
"is_aktif": "on",
"parent_id": 11,
"created_by": "admin",
"updated_by": "admin",
"deleted_by": "Rifqi Munawar",
"deleted_at": "2025-10-05T20:33:22.000000Z",
"created_at": "2025-07-26T13:49:34.000000Z",
"updated_at": "2025-10-05T20:33:22.000000Z"
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/13/del',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:33:22',
                'updated_at' => '2025-10-05 20:33:22',
            ),
            216 => 
            array (
                'id' => 217,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '14',
                'changes' => '{
"id": 14,
"title": "Jurusan",
"url": "\\/master\\/jurusan",
"icon": null,
"caret": 0,
"is_aktif": "on",
"parent_id": 11,
"created_by": "admin",
"updated_by": "unknown",
"deleted_by": "Rifqi Munawar",
"deleted_at": "2025-10-05T20:33:29.000000Z",
"created_at": "2025-07-26T13:53:54.000000Z",
"updated_at": "2025-10-05T20:33:29.000000Z"
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/14/del',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:33:29',
                'updated_at' => '2025-10-05 20:33:29',
            ),
            217 => 
            array (
                'id' => 218,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '15',
                'changes' => '{
"id": 15,
"title": "Kelas",
"url": "\\/master\\/kelas",
"icon": null,
"caret": 0,
"is_aktif": "on",
"parent_id": 11,
"created_by": "admin",
"updated_by": "unknown",
"deleted_by": "Rifqi Munawar",
"deleted_at": "2025-10-05T20:33:36.000000Z",
"created_at": "2025-07-26T13:54:24.000000Z",
"updated_at": "2025-10-05T20:33:36.000000Z"
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/15/del',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:33:36',
                'updated_at' => '2025-10-05 20:33:36',
            ),
            218 => 
            array (
                'id' => 219,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '16',
                'changes' => '{
"id": 16,
"title": "Rekening Bank",
"url": "\\/master\\/rekening",
"icon": null,
"caret": 0,
"is_aktif": "on",
"parent_id": 11,
"created_by": "admin",
"updated_by": "rifqi",
"deleted_by": "Rifqi Munawar",
"deleted_at": "2025-10-05T20:33:43.000000Z",
"created_at": "2025-07-26T14:01:29.000000Z",
"updated_at": "2025-10-05T20:33:43.000000Z"
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/16/del',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:33:43',
                'updated_at' => '2025-10-05 20:33:43',
            ),
            219 => 
            array (
                'id' => 220,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '32',
                'changes' => '{
"id": 32,
"title": "Komisariat",
"url": "\\/komisariat",
"icon": "<i class=\\"fa-solid fa-tree\\"><\\/i>",
"caret": "on",
"is_aktif": 1,
"parent_id": 11,
"created_by": "rifqi",
"updated_by": "rifqi",
"deleted_by": "Rifqi Munawar",
"deleted_at": "2025-10-05T20:33:57.000000Z",
"created_at": "2025-10-05T10:31:53.000000Z",
"updated_at": "2025-10-05T20:33:57.000000Z"
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/32/del',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:33:57',
                'updated_at' => '2025-10-05 20:33:57',
            ),
            220 => 
            array (
                'id' => 221,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '17',
                'changes' => '{
"id": 17,
"title": "Pendaftaran",
"url": "\\/daftar",
"icon": "<i class=\\"fa-solid fa-user-plus\\"><\\/i>",
"caret": 0,
"is_aktif": "on",
"parent_id": null,
"created_by": "admin",
"updated_by": "unknown",
"deleted_by": "Rifqi Munawar",
"deleted_at": "2025-10-05T20:34:11.000000Z",
"created_at": "2025-07-26T14:21:07.000000Z",
"updated_at": "2025-10-05T20:34:11.000000Z"
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/17/del',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:34:11',
                'updated_at' => '2025-10-05 20:34:11',
            ),
            221 => 
            array (
                'id' => 222,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '41',
                'changes' => '{
"id": 41,
"title": "Laporan",
"url": "\\/laporan",
"icon": "<i class=\\"fa-regular fa-clipboard\\"><\\/i>",
"caret": "on",
"is_aktif": 1,
"parent_id": null,
"created_by": "rifqi",
"updated_by": "rifqi",
"deleted_by": "Rifqi Munawar",
"deleted_at": "2025-10-05T20:34:30.000000Z",
"created_at": "2025-10-05T10:36:05.000000Z",
"updated_at": "2025-10-05T20:34:30.000000Z"
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/41/del',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:34:30',
                'updated_at' => '2025-10-05 20:34:30',
            ),
            222 => 
            array (
                'id' => 223,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '28',
                'changes' => '{
"id": 28,
"title": "Saldo Kas",
"url": "\\/saldo",
"icon": "<i class=\\"fa-solid fa-file-invoice\\"><\\/i>",
"caret": 0,
"is_aktif": "on",
"parent_id": null,
"created_by": "admin",
"updated_by": "rifqi",
"deleted_by": "Rifqi Munawar",
"deleted_at": "2025-10-05T20:34:40.000000Z",
"created_at": "2025-07-26T14:34:11.000000Z",
"updated_at": "2025-10-05T20:34:40.000000Z"
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/28/del',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:34:40',
                'updated_at' => '2025-10-05 20:34:40',
            ),
            223 => 
            array (
                'id' => 224,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '45',
                'changes' => '{
"title": {
"from": null,
"to": "Komisariat"
},
"url": {
"from": null,
"to": "\\/master\\/komisariat"
},
"icon": {
"from": null,
"to": null
},
"is_aktif": {
"from": null,
"to": "1"
},
"parent_id": {
"from": null,
"to": "11"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"updated_at": {
"from": null,
"to": "2025-10-05 20:36:01"
},
"created_at": {
"from": null,
"to": "2025-10-05 20:36:01"
},
"id": {
"from": null,
"to": 45
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:36:01',
                'updated_at' => '2025-10-05 20:36:01',
            ),
            224 => 
            array (
                'id' => 225,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '46',
                'changes' => '{
"title": {
"from": null,
"to": "Organisasi"
},
"url": {
"from": null,
"to": "\\/organisasi"
},
"icon": {
"from": null,
"to": "<i class=\\"fa-solid fa-sitemap\\"><\\/i>"
},
"is_aktif": {
"from": null,
"to": "1"
},
"parent_id": {
"from": null,
"to": null
},
"created_by": {
"from": null,
"to": "rifqi"
},
"updated_at": {
"from": null,
"to": "2025-10-05 20:37:11"
},
"created_at": {
"from": null,
"to": "2025-10-05 20:37:11"
},
"id": {
"from": null,
"to": 46
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:37:11',
                'updated_at' => '2025-10-05 20:37:11',
            ),
            225 => 
            array (
                'id' => 226,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => 'http://127.0.0.1:8000/settings/roles/1/permission',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:42:17',
                'updated_at' => '2025-10-05 20:42:17',
            ),
            226 => 
            array (
                'id' => 227,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '47',
                'changes' => '{
"title": {
"from": null,
"to": "Kaderisasi"
},
"url": {
"from": null,
"to": "\\/kaderisasi"
},
"icon": {
"from": null,
"to": "<i class=\\"fa-solid fa-users-viewfinder\\"><\\/i>"
},
"caret": {
"from": null,
"to": "on"
},
"is_aktif": {
"from": null,
"to": "1"
},
"parent_id": {
"from": null,
"to": null
},
"created_by": {
"from": null,
"to": "rifqi"
},
"updated_at": {
"from": null,
"to": "2025-10-05 20:44:05"
},
"created_at": {
"from": null,
"to": "2025-10-05 20:44:05"
},
"id": {
"from": null,
"to": 47
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:44:05',
                'updated_at' => '2025-10-05 20:44:05',
            ),
            227 => 
            array (
                'id' => 228,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '48',
                'changes' => '{
"title": {
"from": null,
"to": "Data Kader"
},
"url": {
"from": null,
"to": "\\/kaderisasi\\/kader"
},
"icon": {
"from": null,
"to": null
},
"is_aktif": {
"from": null,
"to": "1"
},
"parent_id": {
"from": null,
"to": "47"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"updated_at": {
"from": null,
"to": "2025-10-05 20:44:43"
},
"created_at": {
"from": null,
"to": "2025-10-05 20:44:43"
},
"id": {
"from": null,
"to": 48
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:44:43',
                'updated_at' => '2025-10-05 20:44:43',
            ),
            228 => 
            array (
                'id' => 229,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '49',
                'changes' => '{
"title": {
"from": null,
"to": "Struktural"
},
"url": {
"from": null,
"to": "\\/organisasi\\/struktural"
},
"icon": {
"from": null,
"to": null
},
"is_aktif": {
"from": null,
"to": "1"
},
"parent_id": {
"from": null,
"to": "46"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"updated_at": {
"from": null,
"to": "2025-10-05 20:45:30"
},
"created_at": {
"from": null,
"to": "2025-10-05 20:45:30"
},
"id": {
"from": null,
"to": 49
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:45:30',
                'updated_at' => '2025-10-05 20:45:30',
            ),
            229 => 
            array (
                'id' => 230,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '50',
                'changes' => '{
"title": {
"from": null,
"to": "Agenda"
},
"url": {
"from": null,
"to": "\\/kaderisasi\\/agenda"
},
"icon": {
"from": null,
"to": null
},
"is_aktif": {
"from": null,
"to": "1"
},
"parent_id": {
"from": null,
"to": "47"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"updated_at": {
"from": null,
"to": "2025-10-05 20:46:32"
},
"created_at": {
"from": null,
"to": "2025-10-05 20:46:32"
},
"id": {
"from": null,
"to": 50
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:46:32',
                'updated_at' => '2025-10-05 20:46:32',
            ),
            230 => 
            array (
                'id' => 231,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '51',
                'changes' => '{
"title": {
"from": null,
"to": "Publikasi"
},
"url": {
"from": null,
"to": "\\/publikasi"
},
"icon": {
"from": null,
"to": "<i class=\\"fa-solid fa-book\\"><\\/i>"
},
"is_aktif": {
"from": null,
"to": "1"
},
"parent_id": {
"from": null,
"to": null
},
"created_by": {
"from": null,
"to": "rifqi"
},
"updated_at": {
"from": null,
"to": "2025-10-05 20:47:53"
},
"created_at": {
"from": null,
"to": "2025-10-05 20:47:53"
},
"id": {
"from": null,
"to": 51
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:47:53',
                'updated_at' => '2025-10-05 20:47:53',
            ),
            231 => 
            array (
                'id' => 232,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '52',
                'changes' => '{
"title": {
"from": null,
"to": "Artikel"
},
"url": {
"from": null,
"to": "\\/publikasi\\/artikel"
},
"icon": {
"from": null,
"to": null
},
"is_aktif": {
"from": null,
"to": "1"
},
"parent_id": {
"from": null,
"to": "51"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"updated_at": {
"from": null,
"to": "2025-10-05 20:48:22"
},
"created_at": {
"from": null,
"to": "2025-10-05 20:48:22"
},
"id": {
"from": null,
"to": 52
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:48:22',
                'updated_at' => '2025-10-05 20:48:22',
            ),
            232 => 
            array (
                'id' => 233,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '53',
                'changes' => '{
"title": {
"from": null,
"to": "Galeri"
},
"url": {
"from": null,
"to": "\\/publikasi\\/galeri"
},
"icon": {
"from": null,
"to": null
},
"is_aktif": {
"from": null,
"to": "1"
},
"parent_id": {
"from": null,
"to": "51"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"updated_at": {
"from": null,
"to": "2025-10-05 20:48:44"
},
"created_at": {
"from": null,
"to": "2025-10-05 20:48:44"
},
"id": {
"from": null,
"to": 53
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:48:44',
                'updated_at' => '2025-10-05 20:48:44',
            ),
            233 => 
            array (
                'id' => 234,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '54',
                'changes' => '{
"title": {
"from": null,
"to": "Laporan"
},
"url": {
"from": null,
"to": "\\/laporan"
},
"icon": {
"from": null,
"to": "<i class=\\"fa-regular fa-clipboard\\"><\\/i>"
},
"caret": {
"from": null,
"to": "on"
},
"is_aktif": {
"from": null,
"to": "1"
},
"parent_id": {
"from": null,
"to": null
},
"created_by": {
"from": null,
"to": "rifqi"
},
"updated_at": {
"from": null,
"to": "2025-10-05 20:49:41"
},
"created_at": {
"from": null,
"to": "2025-10-05 20:49:41"
},
"id": {
"from": null,
"to": 54
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:49:41',
                'updated_at' => '2025-10-05 20:49:41',
            ),
            234 => 
            array (
                'id' => 235,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '55',
                'changes' => '{
"title": {
"from": null,
"to": "Kaderisasi"
},
"url": {
"from": null,
"to": "\\/laporan\\/kaderisasi"
},
"icon": {
"from": null,
"to": null
},
"is_aktif": {
"from": null,
"to": "1"
},
"parent_id": {
"from": null,
"to": "54"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"updated_at": {
"from": null,
"to": "2025-10-05 20:50:16"
},
"created_at": {
"from": null,
"to": "2025-10-05 20:50:16"
},
"id": {
"from": null,
"to": 55
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:50:16',
                'updated_at' => '2025-10-05 20:50:16',
            ),
            235 => 
            array (
                'id' => 236,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '56',
                'changes' => '{
"title": {
"from": null,
"to": "Agenda"
},
"url": {
"from": null,
"to": "\\/laporan\\/agenda"
},
"icon": {
"from": null,
"to": null
},
"is_aktif": {
"from": null,
"to": "1"
},
"parent_id": {
"from": null,
"to": "54"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"updated_at": {
"from": null,
"to": "2025-10-05 20:50:40"
},
"created_at": {
"from": null,
"to": "2025-10-05 20:50:40"
},
"id": {
"from": null,
"to": 56
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:50:40',
                'updated_at' => '2025-10-05 20:50:40',
            ),
            236 => 
            array (
                'id' => 237,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '57',
                'changes' => '{
"title": {
"from": null,
"to": "Publikasi"
},
"url": {
"from": null,
"to": "\\/laporan\\/publikasi"
},
"icon": {
"from": null,
"to": null
},
"is_aktif": {
"from": null,
"to": "1"
},
"parent_id": {
"from": null,
"to": "54"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"updated_at": {
"from": null,
"to": "2025-10-05 20:51:04"
},
"created_at": {
"from": null,
"to": "2025-10-05 20:51:04"
},
"id": {
"from": null,
"to": 57
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:51:04',
                'updated_at' => '2025-10-05 20:51:04',
            ),
            237 => 
            array (
                'id' => 238,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => 'http://127.0.0.1:8000/settings/roles/1/permission',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:51:28',
                'updated_at' => '2025-10-05 20:51:28',
            ),
            238 => 
            array (
                'id' => 239,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '58',
                'changes' => '{
"title": {
"from": null,
"to": "Rayon"
},
"url": {
"from": null,
"to": "\\/master\\/rayon"
},
"icon": {
"from": null,
"to": null
},
"is_aktif": {
"from": null,
"to": "1"
},
"parent_id": {
"from": null,
"to": "11"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"updated_at": {
"from": null,
"to": "2025-10-05 20:52:50"
},
"created_at": {
"from": null,
"to": "2025-10-05 20:52:50"
},
"id": {
"from": null,
"to": 58
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:52:50',
                'updated_at' => '2025-10-05 20:52:50',
            ),
            239 => 
            array (
                'id' => 240,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => 'http://127.0.0.1:8000/settings/roles/1/permission',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 20:53:22',
                'updated_at' => '2025-10-05 20:53:22',
            ),
            240 => 
            array (
                'id' => 241,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '59',
                'changes' => '{
"title": {
"from": null,
"to": "Kategori Kegiatan"
},
"url": {
"from": null,
"to": "\\/master\\/category"
},
"icon": {
"from": null,
"to": null
},
"is_aktif": {
"from": null,
"to": "1"
},
"parent_id": {
"from": null,
"to": "11"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"updated_at": {
"from": null,
"to": "2025-10-05 21:00:50"
},
"created_at": {
"from": null,
"to": "2025-10-05 21:00:50"
},
"id": {
"from": null,
"to": 59
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 21:00:50',
                'updated_at' => '2025-10-05 21:00:50',
            ),
            241 => 
            array (
                'id' => 242,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => 'http://127.0.0.1:8000/settings/roles/1/permission',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 21:01:14',
                'updated_at' => '2025-10-05 21:01:14',
            ),
            242 => 
            array (
                'id' => 243,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 21:32:37',
                'updated_at' => '2025-10-05 21:32:37',
            ),
            243 => 
            array (
                'id' => 244,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Komisariat',
                'model_type' => 'Modules\\Master\\Models\\Komisariat',
                'model_id' => '1',
                'changes' => '{
"nama_komisariat": {
"from": null,
"to": "Uninus"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "48b6c1a6-b96f-4f7d-9229-6965900af2fb"
},
"updated_at": {
"from": null,
"to": "2025-10-05 21:33:32"
},
"created_at": {
"from": null,
"to": "2025-10-05 21:33:32"
},
"id": {
"from": null,
"to": 1
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/komisariat/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 21:33:32',
                'updated_at' => '2025-10-05 21:33:32',
            ),
            244 => 
            array (
                'id' => 245,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Komisariat',
                'model_type' => 'Modules\\Master\\Models\\Komisariat',
                'model_id' => '1',
                'changes' => '{
"kampus": {
"from": null,
"to": "Universitas Islam Nusantara"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-10-05T21:33:32.000000Z",
"to": "2025-10-05 21:35:17"
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/komisariat/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 21:35:17',
                'updated_at' => '2025-10-05 21:35:17',
            ),
            245 => 
            array (
                'id' => 246,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Komisariat',
                'model_type' => 'Modules\\Master\\Models\\Komisariat',
                'model_id' => '2',
                'changes' => '{
"nama_komisariat": {
"from": null,
"to": "Mahbub Djunaidi"
},
"kampus": {
"from": null,
"to": "IWU"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "8e41a6db-14c1-44bd-8ed1-ef93b14acb11"
},
"updated_at": {
"from": null,
"to": "2025-10-05 21:35:35"
},
"created_at": {
"from": null,
"to": "2025-10-05 21:35:35"
},
"id": {
"from": null,
"to": 2
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/komisariat/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 21:35:35',
                'updated_at' => '2025-10-05 21:35:35',
            ),
            246 => 
            array (
                'id' => 247,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus Komisariat',
                'model_type' => 'Modules\\Master\\Models\\Komisariat',
                'model_id' => '2',
                'changes' => '{
"id": 2,
"uuid": "8e41a6db-14c1-44bd-8ed1-ef93b14acb11",
"nama_komisariat": "Mahbub Djunaidi",
"kampus": "IWU",
"created_by": "rifqi",
"updated_by": "unknown",
"deleted_by": "rifqi",
"deleted_at": "2025-10-05T21:36:25.000000Z",
"created_at": "2025-10-05T21:35:35.000000Z",
"updated_at": "2025-10-05T21:36:25.000000Z"
}',
                'url_access' => 'http://127.0.0.1:8000/master/komisariat/2/del',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 21:36:26',
                'updated_at' => '2025-10-05 21:36:26',
            ),
            247 => 
            array (
                'id' => 248,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => 'http://127.0.0.1:8000/settings/roles/1/permission',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 21:36:56',
                'updated_at' => '2025-10-05 21:36:56',
            ),
            248 => 
            array (
                'id' => 249,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Percobaan Hapus Tanpa Akses di Menu: Komisariat_/master/komisariat',
                'model_type' => 'Akses',
                'model_id' => '0',
                'changes' => '{
"akses": "Ditolak",
"url": "\\/master\\/komisariat"
}',
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 21:37:09',
                'updated_at' => '2025-10-05 21:37:09',
            ),
            249 => 
            array (
                'id' => 250,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Roles',
                'model_type' => 'Modules\\Settings\\Models\\Roles',
                'model_id' => '1',
                'changes' => NULL,
                'url_access' => 'http://127.0.0.1:8000/settings/roles/1/permission',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 21:37:47',
                'updated_at' => '2025-10-05 21:37:47',
            ),
            250 => 
            array (
                'id' => 251,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '59',
                'changes' => '{
"url": {
"from": "\\/master\\/category",
"to": "\\/master\\/kategori"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-10-05T21:00:50.000000Z",
"to": "2025-10-05 21:40:59"
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 21:40:59',
                'updated_at' => '2025-10-05 21:40:59',
            ),
            251 => 
            array (
                'id' => 252,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah KategoriAgenda',
                'model_type' => 'Modules\\Master\\Models\\KategoriAgenda',
                'model_id' => '1',
                'changes' => '{
"nama_kategori": {
"from": null,
"to": "Formal"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "41627e2c-d53c-40f8-b93e-214da2bf4806"
},
"updated_at": {
"from": null,
"to": "2025-10-05 21:44:02"
},
"created_at": {
"from": null,
"to": "2025-10-05 21:44:02"
},
"id": {
"from": null,
"to": 1
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/kategori/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 21:44:02',
                'updated_at' => '2025-10-05 21:44:02',
            ),
            252 => 
            array (
                'id' => 253,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah KategoriAgenda',
                'model_type' => 'Modules\\Master\\Models\\KategoriAgenda',
                'model_id' => '2',
                'changes' => '{
"nama_kategori": {
"from": null,
"to": "Formal"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "9642892e-39f4-4f5c-9cd5-8b518b38675e"
},
"updated_at": {
"from": null,
"to": "2025-10-05 21:44:42"
},
"created_at": {
"from": null,
"to": "2025-10-05 21:44:42"
},
"id": {
"from": null,
"to": 2
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/kategori/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 21:44:42',
                'updated_at' => '2025-10-05 21:44:42',
            ),
            253 => 
            array (
                'id' => 254,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Hapus KategoriAgenda',
                'model_type' => 'Modules\\Master\\Models\\KategoriAgenda',
                'model_id' => '1',
                'changes' => '{
"id": 1,
"uuid": "41627e2c-d53c-40f8-b93e-214da2bf4806",
"nama_kategori": "Formal",
"created_by": "rifqi",
"updated_by": "unknown",
"deleted_by": "rifqi",
"deleted_at": "2025-10-05T21:45:49.000000Z",
"created_at": "2025-10-05T21:44:02.000000Z",
"updated_at": "2025-10-05T21:45:49.000000Z"
}',
                'url_access' => 'http://127.0.0.1:8000/master/kategori/1/del',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 21:45:49',
                'updated_at' => '2025-10-05 21:45:49',
            ),
            254 => 
            array (
                'id' => 255,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah KategoriAgenda',
                'model_type' => 'Modules\\Master\\Models\\KategoriAgenda',
                'model_id' => '3',
                'changes' => '{
"nama_kategori": {
"from": null,
"to": "Non-Formal"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "23bb5010-0914-47e4-b168-6364af14986b"
},
"updated_at": {
"from": null,
"to": "2025-10-05 21:46:01"
},
"created_at": {
"from": null,
"to": "2025-10-05 21:46:01"
},
"id": {
"from": null,
"to": 3
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/kategori/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 21:46:01',
                'updated_at' => '2025-10-05 21:46:01',
            ),
            255 => 
            array (
                'id' => 256,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah KategoriAgenda',
                'model_type' => 'Modules\\Master\\Models\\KategoriAgenda',
                'model_id' => '4',
                'changes' => '{
"nama_kategori": {
"from": null,
"to": "Informal"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "264b88dd-f3c2-4494-9b6f-e02a64e7503d"
},
"updated_at": {
"from": null,
"to": "2025-10-05 21:46:15"
},
"created_at": {
"from": null,
"to": "2025-10-05 21:46:15"
},
"id": {
"from": null,
"to": 4
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/kategori/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 21:46:15',
                'updated_at' => '2025-10-05 21:46:15',
            ),
            256 => 
            array (
                'id' => 257,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 22:05:59',
                'updated_at' => '2025-10-05 22:05:59',
            ),
            257 => 
            array (
                'id' => 258,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Rayon',
                'model_type' => 'Modules\\Master\\Models\\Rayon',
                'model_id' => '1',
                'changes' => '{
"nama_rayon": {
"from": null,
"to": "Teknik"
},
"fakultas": {
"from": null,
"to": "Teknik"
},
"komisariat_id": {
"from": null,
"to": "1"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "2febfd28-e00c-4c73-bc8c-dbf469579d81"
},
"updated_at": {
"from": null,
"to": "2025-10-05 22:06:12"
},
"created_at": {
"from": null,
"to": "2025-10-05 22:06:12"
},
"id": {
"from": null,
"to": 1
}
}',
                'url_access' => 'http://127.0.0.1:8000/master/rayon/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 22:06:12',
                'updated_at' => '2025-10-05 22:06:12',
            ),
            258 => 
            array (
                'id' => 259,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'login',
                'model_type' => NULL,
                'model_id' => NULL,
                'changes' => NULL,
                'url_access' => NULL,
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 19:38:25',
                'updated_at' => '2025-10-06 19:38:25',
            ),
            259 => 
            array (
                'id' => 260,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '49',
                'changes' => '{
"is_aktif": {
"from": 1,
"to": "0"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-10-05T20:45:30.000000Z",
"to": "2025-10-06 19:38:59"
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 19:38:59',
                'updated_at' => '2025-10-06 19:38:59',
            ),
            260 => 
            array (
                'id' => 261,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Update Menu',
                'model_type' => 'Modules\\Settings\\Models\\Menu',
                'model_id' => '46',
                'changes' => '{
"is_aktif": {
"from": 1,
"to": "0"
},
"updated_by": {
"from": "unknown",
"to": "rifqi"
},
"updated_at": {
"from": "2025-10-05T20:37:11.000000Z",
"to": "2025-10-06 19:39:09"
}
}',
                'url_access' => 'http://127.0.0.1:8000/settings/menu/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 19:39:09',
                'updated_at' => '2025-10-06 19:39:09',
            ),
            261 => 
            array (
                'id' => 262,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Kader',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Kader',
                'model_id' => '1',
                'changes' => '{
"fullname": {
"from": null,
"to": "Rifqi Munawar Ridwan"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "049ad5fb-99d3-4949-9858-49f4525b9e9a"
},
"updated_at": {
"from": null,
"to": "2025-10-06 20:24:35"
},
"created_at": {
"from": null,
"to": "2025-10-06 20:24:35"
},
"id": {
"from": null,
"to": 1
}
}',
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/kader/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 20:24:36',
                'updated_at' => '2025-10-06 20:24:36',
            ),
            262 => 
            array (
                'id' => 263,
                'user_id' => 2,
                'username' => 'rifqi',
                'activity' => 'Tambah Agenda',
                'model_type' => 'Modules\\Kaderisasi\\Models\\Agenda',
                'model_id' => '1',
                'changes' => '{
"title": {
"from": null,
"to": "Mapaba"
},
"created_by": {
"from": null,
"to": "rifqi"
},
"uuid": {
"from": null,
"to": "2ccde2b8-040c-4a7a-a193-2e08645b1ef7"
},
"updated_at": {
"from": null,
"to": "2025-10-06 20:36:38"
},
"created_at": {
"from": null,
"to": "2025-10-06 20:36:38"
},
"id": {
"from": null,
"to": 1
}
}',
                'url_access' => 'http://127.0.0.1:8000/kaderisasi/agenda/store',
                'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 20:36:38',
                'updated_at' => '2025-10-06 20:36:38',
            ),
        ));
        
        
    }
}