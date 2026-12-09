<?php

use App\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Smoke tests for the seeded demo site.
 *
 * They run against a real database (the CI job seeds one) and are skipped when
 * no database is reachable, so `vendor/bin/phpunit` stays usable on a machine
 * that has not started MySQL yet.
 *
 * The assertions read their expectations from the database rather than
 * hard-coding ids, so they keep working if the seeder is extended.
 */
class DemoSiteTest extends TestCase
{
    const SELLER_EMAIL = 'seller01@example.com';
    const DEMO_PASSWORD = 'demo1234';

    protected function setUp()
    {
        parent::setUp();

        // The signup flow hands MAIL_REPLY_TO to Swift Mailer, which rejects an
        // empty address. Seed a safe value so the suite does not depend on the
        // developer's .env.
        putenv('MAIL_REPLY_TO=noreply@example.com');
        putenv('MAIL_REPLY_TO_NAME=Ishto Demo');

        try {
            DB::connection()->getPdo();
        } catch (\Exception $error) {
            $this->markTestSkipped(
                'No database connection. Start MySQL, run "php artisan migrate --seed", then retry. (' .
                $error->getMessage() . ')'
            );
        }

        if (!Schema::hasTable('users') || !Schema::hasTable('tbl_item')) {
            $this->markTestSkipped('The Ishto schema is missing. Run: php artisan migrate --seed');
        }

        if (!DB::table('users')->where('u_email', self::SELLER_EMAIL)->exists()) {
            $this->markTestSkipped('Demo data is missing. Run: php artisan migrate --seed');
        }
    }

    public function testSignupPageRenders()
    {
        $response = $this->get('/signup');

        $this->assertResponseStatus(200);

        $html = $this->response->getContent();
        $this->assertTrue(strpos($html, 'name="firstName"') !== false, 'The signup form is missing the first name field.');
        $this->assertTrue(strpos($html, 'name="email"') !== false, 'The signup form is missing the email field.');
    }

    public function testSignupCreatesAnAccount()
    {
        $email = 'demo-signup-' . time() . '-' . mt_rand(1000, 9999) . '@example.org';

        $response = $this->post('/registerUser', array(
            'firstName' => 'Demo',
            'lastName' => 'Signup',
            'country_hidden' => (string) DB::table('countries')->value('ctr_id'),
            'email' => $email,
            'phone' => '5550100',
            'password' => 'demo-signup-pass',
            'fb_id' => '',
            't_id' => '',
            'l_id' => '',
        ));

        $this->assertResponseStatus(200);

        $payload = json_decode($this->response->getContent(), true);
        $this->assertSame('success', $payload['result']);
        $this->seeInDatabase('users', array('u_email' => $email));
    }

    public function testSeededSellerCanLogIn()
    {
        $response = $this->post('/loginUser', array(
            'email' => self::SELLER_EMAIL,
            'password' => self::DEMO_PASSWORD,
        ));

        $this->assertResponseStatus(200);

        $payload = json_decode($this->response->getContent(), true);
        $this->assertSame('success', $payload['result']);
        $this->assertTrue(Auth::check(), 'The login response was successful but no user was signed in.');
    }

    public function testProductListingRenders()
    {
        $response = $this->get('/products');

        $this->assertResponseStatus(200);

        $newest = DB::table('tbl_item')->where('i_status', 1)->orderBy('i_id', 'desc')->value('i_name');
        $this->assertTrue(
            strpos($this->response->getContent(), ucwords($newest)) !== false,
            'The product listing did not render the newest seeded product (' . $newest . ').'
        );
    }

    public function testProductDetailRenders()
    {
        $product = DB::table('tbl_item')->where('i_status', 1)->orderBy('i_id', 'asc')->first();

        $response = $this->get('/product/' . $product->i_id);

        $this->assertResponseStatus(200);
        $this->assertTrue(
            strpos($this->response->getContent(), ucwords($product->i_name)) !== false,
            'The product page did not render the product name.'
        );
    }

    public function testQaIndexRenders()
    {
        $thread = DB::table('forum_discussion')->orderBy('id', 'asc')->first();

        $response = $this->get('/discuss');

        $this->assertResponseStatus(200);
        $this->assertTrue(
            strpos($this->response->getContent(), $thread->title) !== false,
            'The Q&A index did not render the seeded thread "' . $thread->title . '".'
        );
    }

    public function testAddProductRejectsAnEmptyForm()
    {
        $seller = User::where('u_email', self::SELLER_EMAIL)->first();
        $this->be($seller);

        $before = DB::table('tbl_item')->count();

        $response = $this->post('/insertProduct', array());

        $this->assertResponseStatus(200);

        $payload = json_decode($this->response->getContent(), true);
        $this->assertSame('validation_error', $payload['result']);
        $this->assertSame($before, DB::table('tbl_item')->count(), 'An invalid product form must not insert a row.');
    }
}
