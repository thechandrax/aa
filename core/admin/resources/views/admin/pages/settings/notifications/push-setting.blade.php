<div>
    <div class="white-box">
        @php
            $clientConfig = getJsonFile('cloud-messaging.json', 'firebase');
            $adminConfig = getJsonFile('admin-sdk.json', 'firebase');
        @endphp
        <div class="flex justify-between items-center flex-wrap gap-3 mb-6">
            <p class="m-text font-medium">{{ __('Push Notification Settings') }}</p>
            <div class="flex gap-2 flex-wrap">
                <button data-modal-target="help" class="btn-primary outlined">
                    <i class="ph ph-question"></i>{{ __('Help') }}
                </button>
                <button data-modal-target="test-firebase-notification" class="btn-primary outlined">
                    <i class="ph ph-question"></i>{{ __('Test Notification') }}
                </button>
            </div>
            <x-admin::modal title="Get Help for Firebase Config" modalId="help">
                <div>
                    <h4>How to Get Firebase Configuration</h4>

                    <h6>Step 1: Go to Firebase Console</h6>
                    <p>
                        Visit the <a href="https://console.firebase.google.com/" class="underline text-primary"
                            target="_blank">Firebase Console</a>
                        and log in using your Google account.
                    </p>

                    <h6>Step 2: Create a New Project</h6>
                    <p>
                        - Click on <strong>"Add Project"</strong>.<br>
                        - Follow the on-screen instructions to create a new project.<br>
                        - If you already have a project, select it from the console.
                    </p>

                    <h6>Step 3: Add a Web App</h6>
                    <p>
                        - Inside your project dashboard, click on the <strong>`</>` (Web icon)</strong> to register a
                        web app.<br>
                        - Enter a name for your app (e.g., "My Web App").<br>
                        - Click on <strong>"Register app"</strong>.
                    </p>

                    <h6>Step 4: Get the Configuration</h6>
                    <p>
                        After registering, Firebase will display your app's configuration details, which will look like
                        this:
                    </p>

                    <pre>
                const firebaseConfig = {
                    apiKey: "YOUR_API_KEY",
                    authDomain: "YOUR_PROJECT_ID.firebaseapp.com",
                    projectId: "YOUR_PROJECT_ID",
                    storageBucket: "YOUR_PROJECT_ID.appspot.com",
                    messagingSenderId: "YOUR_MESSAGING_SENDER_ID",
                    appId: "YOUR_APP_ID",
                    measurementId: "YOUR_MEASUREMENT_ID" // Optional
                };
                    </pre>

                    <h6>Step 5: Copy and Paste the Configuration</h6>
                    <p>
                        Copy the provided configuration code and paste it into your HTML or JavaScript file
                        where you need to initialize Firebase.
                    </p>

                    <h6>Step 6: Include Firebase SDK</h6>
                    <p>
                        To make the configuration work, include the Firebase SDK in your HTML file using this script:
                    </p>

                    <h6>Final Note</h6>
                    <p>
                        Replace all placeholder values (e.g., <strong>YOUR_API_KEY</strong>) with the actual details
                        provided
                        in your Firebase console.
                    </p>
                </div>
            </x-admin::modal>
        </div>
        <form action="{{ route('admin.settings.notification.services.store', 'broadcast') }}" method="POST"
            class="space-y-4 xl:space-y-6 form-submit-add">
            @csrf
            <div class="flex items-center gap-3 rounded-md border border-error/40 px-4 py-3 bg-error/5 mb-6">
                <i class="ph ph-lightbulb text-error"></i>
                <p class="text-error s-text">
                    {{ __('If you want to send push notification by the firebase, Your system must be SSL certified') }}
                </p>
            </div>
            <!-- firebase cloud messaging -->
            <div class="white-box space-y-4 xl:space-y-6">
                <div class="flex justify-between items-center">
                    <p class="font-normal">{{ __('Firebase Cloud Messaging Credentials') }}</p>

                    <div class="flex gap-3">
                        <button type="button" data-modal-target="client-config-upload-modal"
                            class="btn-primary outlined"><i
                                class="ph ph-upload-simple"></i>{{ __('Upload Config File') }}</button>
                        <a href="{{ route('admin.settings.notification.firebase.json.download', 'client') }}"
                            class="btn-primary outlined"><i class="ph ph-question"></i>{{ __('Download File') }}</a>
                    </div>
                </div>
                <x-admin::text-input-group name="apiKey" label="API Key"
                    value="{{ data_get($clientConfig, 'apiKey') }}" />
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 xl:gap-6 mb-6">

                    <x-admin::text-input-group name="authDomain" label="Auth Domain"
                        value="{{ data_get($clientConfig, 'authDomain') }}" />
                    <x-admin::text-input-group name="projectId" label="Project Id"
                        value="{{ data_get($clientConfig, 'projectId') }}" />
                    <x-admin::text-input-group id="storageBucket" name="storageBucket" label="Storage Bucket"
                        value="{{ data_get($clientConfig, 'storageBucket') }}" />
                    <x-admin::text-input-group name="messagingSenderId" label="Messaging Sender Id"
                        value="{{ data_get($clientConfig, 'messagingSenderId') }}" />
                    <x-admin::text-input-group name="appId" label="App Id"
                        value="{{ data_get($clientConfig, 'appId') }}" />
                    <x-admin::text-input-group name="measurementId" label="Measurement Id"
                        value="{{ data_get($clientConfig, 'measurementId') }}" />
                    <div class="col-span-3">
                        <x-admin::text-input-group name="vapidKey" label="Web Push certificates (Vapid Key)"
                            value="{{ data_get($clientConfig, 'vapidKey') }}" />
                    </div>
                </div>
            </div>
            <!-- firebase admin sdk -->
            <div class="white-box space-y-4 xl:space-y-6">
                <div class="flex justify-between items-center">
                    <p class="font-normal">{{ __('Firebase Admin SDK Credentials') }}</p>
                    <div class="flex gap-3">
                        <button type="button" data-modal-target="admin-config-upload-modal"
                            class="btn-primary outlined"><i
                                class="ph ph-upload-simple"></i>{{ __('Upload Config File') }}</button>
                        <a href="{{ route('admin.settings.notification.firebase.json.download', 'admin') }}"
                            class="btn-primary outlined"><i class="ph ph-question"></i>{{ __('Download File') }}</a>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 xl:gap-6 mb-6">
                    <x-admin::text-input-group name="type" label="Type"
                        value="{{ data_get($adminConfig, 'type') }}" />
                    <x-admin::text-input-group name="project_id" label="Project Id"
                        value="{{ data_get($adminConfig, 'project_id') }}" />
                    <x-admin::text-input-group name="private_key_id" label="Private Key Id"
                        value="{{ data_get($adminConfig, key: 'private_key_id') }}" />
                    <x-admin::textarea-group name="private_key" label="Private Key"
                        value="{{ data_get($adminConfig, 'private_key') }}" />
                    <x-admin::text-input-group name="client_email" label="Client Email"
                        value="{{ data_get($adminConfig, 'client_email') }}" />
                    <x-admin::text-input-group name="client_id" label="Client Id"
                        value="{{ data_get($adminConfig, 'client_id') }}" />
                    <x-admin::text-input-group name="auth_uri" label="Auth URI"
                        value="{{ data_get($adminConfig, 'auth_uri') }}" />
                    <x-admin::text-input-group name="token_uri" label="Token URI"
                        value="{{ data_get($adminConfig, 'token_uri') }}" />
                    <x-admin::text-input-group name="auth_provider_x509_cert_url" label="Auth Provider x509 Cart Url"
                        value="{{ data_get($adminConfig, 'auth_provider_x509_cert_url') }}" />
                    <x-admin::text-input-group name="client_x509_cert_url" label="Client X509 Cert Url"
                        value="{{ data_get($adminConfig, 'client_x509_cert_url') }}" />
                    <x-admin::text-input-group name="universe_domain" label="Universe Domain"
                        value="{{ data_get($adminConfig, 'universe_domain') }}" />
                </div>
            </div>
            <div class="flex justify-end gap-4 mt-4">
                <x-admin::primary-button type="submit">
                    <span>{{ __('Save') }}</span>
                </x-admin::primary-button>
            </div>
        </form>
    </div>

    <x-admin::modal title="Upload Configuration File" modalId="client-config-upload-modal">
        <form action="{{ route('admin.settings.notification.firebase.json', 'client') }}"
            enctype="multipart/form-data" method="POST" class="form-submit-add">
            @csrf
            <div class="mb-6">
                <div>
                    <div class="form-input mb-2">
                        <input type="file" name="file" id="file" placeholder="{{ __('Enter Text') }}" />
                        <label for="file">{{ __('Upload Your firebase config File') }}</label>
                        <span
                            class="inline-block absolute px-3 py-1.5 rounded-md bg-neutral-30 dark:bg-neutral-903 right-3 top-1/2 -translate-y-1/2">{{ _('Choose File') }}</span>
                    </div>
                    <span class="input-text-error"></span>
                </div>
                <p class="text-neutral-300">{{ __('Supported Files: json') }}</p>
            </div>
            <div class="flex gap-3">
                <x-admin::primary-button type="submit">
                    <span>{{ __('Submit') }}</span>
                </x-admin::primary-button>
            </div>
        </form>
    </x-admin::modal>
    <x-admin::modal title="Upload Configuration File" modalId="admin-config-upload-modal">
        <form action="{{ route('admin.settings.notification.firebase.json', 'admin') }}"
            enctype="multipart/form-data" method="POST" class="form-submit-add">
            @csrf
            <div class="mb-6">
                <div>
                    <div class="form-input mb-2">
                        <input type="file" name="file" id="file" placeholder="{{ __('Enter Text') }}" />
                        <label for="file">{{ __('Upload Your firebase config File') }}</label>
                        <span
                            class="inline-block absolute px-3 py-1.5 rounded-md bg-neutral-30 dark:bg-neutral-903 right-3 top-1/2 -translate-y-1/2">{{ _('Choose File') }}</span>
                    </div>
                    <span class="input-text-error"></span>
                </div>
                <p class="text-neutral-300">{{ __('Supported Files: json') }}</p>
            </div>
            <div class="flex gap-3">
                <x-admin::primary-button type="submit">
                    <span>{{ __('Submit') }}</span>
                </x-admin::primary-button>
            </div>
        </form>
    </x-admin::modal>
    <x-admin::modal title="Send Test Notification Using Firebase" modalId="test-firebase-notification">
        <form action="{{ route('admin.settings.notification.test.firebase') }}" method="POST"
            class="form-submit-add">
            @csrf
            <div class="mb-6">
                <x-admin::text-input-group name="title" label="Title" />
                <x-admin::text-input-group name="message" label="Test Message" />
            </div>
            <div class="flex gap-3">
                <x-admin::primary-button type="submit">
                    <span>{{ __('Submit') }}</span>
                </x-admin::primary-button>
            </div>
        </form>
    </x-admin::modal>
</div>
