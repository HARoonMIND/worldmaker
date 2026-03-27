@extends('layouts.app')

@section('title', 'Refund Policy')

@section('content')
    <!-- Page Header -->
    <section style="background: linear-gradient(135deg, #368ba2 0%, #00b19e 100%); color: white; padding: 60px 0; text-align: center;">
        <div class="container">
            <h1 style="font-size: 42px; font-weight: 700;">Refund Policy</h1>
            <p>Transaction and refund policy with disclaimer</p>
        </div>
    </section>

    <!-- Refund Content -->
    <section style="padding: 60px 0; background: #ffffff;">
        <div class="container">
            <div class="row">
                <div class="col-md-10 mx-auto">
                    <div class="refund-content" style="background: white; padding: 40px; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.05);">
                        
                        <div class="refund-section" style="margin-bottom: 30px;">
                            <h3 style="color: #368ba2; margin-bottom: 20px; font-weight: 600;">Transaction and refund policy with disclaimer</h3>
                            
                            <p style="font-size: 15px; line-height: 1.8; color: #555; text-align: justify; margin-bottom: 20px;">
                                It is a computer generated electronic record and does not require any physical or digital signature. You shall register to become a user of the Website only if you are 18 years of age or older and can enter into binding contracts in accordance with applicable laws.
                            </p>

                            <p style="font-size: 15px; line-height: 1.8; color: #555; text-align: justify; margin-bottom: 20px;">
                                Respectively, you are responsible for all activities that occur under your account / using your secure password and Protector shall not be liable for any such changes or actions taken on the Website using your secure password.
                            </p>

                            <p style="font-size: 15px; line-height: 1.8; color: #555; text-align: justify; margin-bottom: 20px;">
                                You may, upon request from time to time, freeze/unfreeze the original copies of relevant documents, proof of transactions, invoices or other records which may be required for the production of documents by Your Account Examiners, Facilitation Focus, government authorities or by law. may be necessary for every thing.
                            </p>

                            <p style="font-size: 15px; line-height: 1.8; color: #555; text-align: justify; margin-bottom: 20px;">
                                Third party payment gateway and facility providers, and/or government agencies and/or law enforcement agencies shall allow the determination and inspection of relevant records and other data about the Customer at any time and without prior notice. Fees Third party payment gateway charges for provision of services will be applicable from time to time. You agree that Razor Fee will be charged in the manner prescribed by the Broker and the Activity. The third party payment gateway reserves the right to update the license amount charged at its sole discretion.
                            </p>

                            <p style="font-size: 15px; line-height: 1.8; color: #555; text-align: justify; margin-bottom: 20px;">
                                You also agree to provide true, name, current and complete information about yourself when asked by the Website. If You provide any information that is untrue, inaccurate, updated or incomplete (or is untrue, inaccurate or incomplete), or the Third Party Payment Gateway has reasonable grounds to suspect that such information is untrue, inaccurate, updated or is not opaque then it reserves the right to suspend or terminate your account.
                            </p>

                            <p style="font-size: 15px; line-height: 1.8; color: #555; text-align: justify; margin-bottom: 20px;">
                                If a chargeback results from a transaction completed fraudulently, such chargeback will be determined in priority.
                            </p>

                            <p style="font-size: 15px; line-height: 1.8; color: #555; text-align: justify; margin-bottom: 20px;">
                                You acknowledge that there shall be no liability in respect of fees, whether international or premium. Under NPCI/2022-23/RMD/001 you will be liable under initiative in case of breach of fraud limit under amount of NP circle. You understand and agree that the decision of NP Corporation or the respective contracting bank, as the case may be, shall be final and binding. Any statutory changes will be made by you. We will increase monthly. You acknowledge and agree that the third party payment gateway is not responsible for such open or preferred preferences, and does not and does not endorse any content, advertisements, products and is not responsible or liable. or other material available on or from such site or resource. You further acknowledge and agree that the Third Party Payment Gateway shall not be responsible or liable, directly or indirectly, for any damage or loss caused or alleged to be caused by or in connection with the use of any Content, Goods or . Services. Any such site or resource. Your interaction with any third party accessed through the Website is at your own risk, and any such act, omission, conflict, representation, conflict, breach or collusion of the third party payment gateway, or any personal injury No responsibility will be taken for responsibility. Death, property damage, or other loss or expenses resulting from your interaction with a third party.
                            </p>

                            <p style="font-size: 15px; line-height: 1.8; color: #555; text-align: justify; margin-bottom: 20px;">
                                Card Payment Network reserves the right to modify its status, position and information. We may need to amend, modify or change these provisions in accordance with amendments to the Card Payment Network and such amendments, if any, may be deemed to be effective differently from you. You may not assign or otherwise transfer your rights or obligations under these Agreements. Your rights and obligations under the obligation of the third party payment gateway may be subject to any such assignment without modification of the Filter and without notice to you. If we breach any such breach or act upon someone else's breach, we are not waiving our right to act with respect to future or similar breaches.
                            </p>
                        </div>

                        <div class="refund-section" style="background: #f8f9fa; padding: 25px; border-radius: 8px; border-left: 4px solid #368ba2; margin-bottom: 30px;">
                            <h4 style="color: #368ba2; font-weight: 600; margin-bottom: 15px;">Important Note</h4>
                            <p style="font-size: 15px; line-height: 1.8; color: #555; text-align: justify; margin-bottom: 0;">
                                The user of worldmakers.in is subject to the <a href="{{ route('terms') }}" style="color: #368ba2;">Terms and conditions</a> available through their link. The payment policy or refund policy of "WorldMakers.in" will work as per the policy of the third party services (payment gateway) company engaged. Our company is not responsible for the payment transaction of this (payment gateway) No. and we will not do any refund or claim.
                            </p>
                        </div>

                        <div class="refund-section">
                            <p style="font-size: 15px; line-height: 1.8; color: #555; text-align: justify;">
                                For any queries regarding refunds, please contact us at <a href="mailto:support@worldmakers.in" style="color: #368ba2;">support@worldmakers.in</a>
                            </p>
                        </div>

                        <div class="text-center mt-5 pt-4" style="border-top: 1px solid #eee;">
                            <p style="color: #666; font-size: 14px;">Last updated: {{ date('F Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
