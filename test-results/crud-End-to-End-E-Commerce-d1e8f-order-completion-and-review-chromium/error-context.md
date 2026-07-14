# Instructions

- Following Playwright test failed.
- Explain why, be concise, respect Playwright best practices.
- Provide a snippet of code with the fix, if possible.

# Test info

- Name: crud.spec.js >> End-to-End E-Commerce Flow Tests >> Buyer catalog, cart, checkout, payment, order completion, and review
- Location: tests\playwright\crud.spec.js:64:3

# Error details

```
Test timeout of 30000ms exceeded.
```

```
Error: page.selectOption: Test timeout of 30000ms exceeded.
Call log:
  - waiting for locator('select[name="payment_method"]')

```

# Page snapshot

```yaml
- generic [ref=e2]:
  - navigation [ref=e3]:
    - generic [ref=e4]:
      - generic [ref=e6]:
        - list [ref=e7]:
          - listitem [ref=e8]:
            - link "Stack" [ref=e9] [cursor=pointer]:
              - /url: "#stack"
              - button "Stack" [ref=e10]:
                - img [ref=e12]
                - text: Stack
          - listitem [ref=e14]:
            - link "Context" [ref=e15] [cursor=pointer]:
              - /url: "#context"
              - button "Context" [ref=e16]:
                - img [ref=e18]
                - text: Context
          - listitem [ref=e20]:
            - link "Debug" [ref=e21] [cursor=pointer]:
              - /url: "#debug"
              - button "Debug" [ref=e22]:
                - img [ref=e24]
                - text: Debug
          - listitem [ref=e26]:
            - link "Flare" [ref=e27] [cursor=pointer]:
              - /url: https://flareapp.io/?utm_campaign=ignition&utm_source=ignition
              - button "Flare" [ref=e28]:
                - img [ref=e30]
                - text: Flare
        - list [ref=e35]:
          - listitem [ref=e36]:
            - link "Share" [ref=e37] [cursor=pointer]:
              - /url: "#share"
              - button "Share" [ref=e38]:
                - img [ref=e40]
                - text: Share
            - generic:
              - generic:
                - generic:
                  - heading "Share with Flare" [level=4]
                  - link "Docs":
                    - /url: https://flareapp.io/docs/ignition/introducing-ignition/sharing-errors?utm_campaign=ignition&utm_source=ignition
                    - text: Docs
                    - img
                - list:
                  - listitem:
                    - generic:
                      - checkbox "Stack" [checked]
                      - generic: Stack
                  - listitem:
                    - generic:
                      - checkbox "Context" [checked]
                      - generic: Context
                  - listitem:
                    - generic:
                      - checkbox "Debug" [checked]
                      - generic: Debug
                - generic:
                  - button "Create Share":
                    - img
                    - text: Create Share
          - listitem [ref=e42]:
            - link "Docs" [ref=e43] [cursor=pointer]:
              - /url: https://laravel.com/docs/
              - button "Docs" [ref=e44]:
                - img [ref=e46]
                - text: Docs
          - listitem [ref=e48]:
            - link [ref=e49] [cursor=pointer]:
              - /url: "#settings"
              - button [ref=e50]:
                - img [ref=e52]
            - generic:
              - generic:
                - generic:
                  - heading "Ignition Settings" [level=4]
                  - link "Docs":
                    - /url: https://flareapp.io/ignition?utm_campaign=ignition&utm_source=ignition
                    - text: Docs
                    - img
                - generic:
                  - text: Editor
                  - generic:
                    - combobox "Editor":
                      - option "Clipboard"
                      - option "Sublime"
                      - option "TextMate"
                      - option "Emacs"
                      - option "MacVim"
                      - option "PhpStorm" [selected]
                      - option "PHPStorm Remote"
                      - option "Idea"
                      - option "VS Code"
                      - option "VS Code Insiders"
                      - option "VS Code Remote"
                      - option "VS Code Insiders Remote"
                      - option "VS Codium"
                      - option "Cursor"
                      - option "Atom"
                      - option "Nova"
                      - option "NetBeans"
                      - option "Xdebug"
                    - generic:
                      - img
                - generic:
                  - text: Theme
                  - button "auto":
                    - generic:
                      - generic:
                        - generic:
                          - generic:
                            - img
                        - generic:
                          - generic:
                            - img
                        - generic:
                          - generic:
                            - img
                      - generic: auto
                - generic:
                  - button "Save settings"
                - paragraph:
                  - text: Settings will be saved locally in
                  - code: ~/.ignition.json
                  - text: .
      - link "Call to undefined relationship [payment] on model [App\\Models\\Order]." [ref=e56] [cursor=pointer]:
        - /url: "#top"
        - generic [ref=e57]: Call to undefined relationship [payment] on model [App\Models\Order].
  - main [ref=e58]:
    - main [ref=e62]:
      - generic [ref=e64]:
        - generic [ref=e65]:
          - generic [ref=e67]:
            - generic [ref=e68]: Illuminate
            - generic [ref=e69]: \
            - generic [ref=e70]: Database
            - generic [ref=e71]: \
            - generic [ref=e72]: Eloquent
            - generic [ref=e73]: \
            - generic [ref=e74]: RelationNotFoundException
          - generic [ref=e75]:
            - generic [ref=e76]: PHP 8.1.10
            - generic [ref=e77]:
              - img [ref=e78]
              - text: 10.50.2
        - generic [ref=e81]: Call to undefined relationship [payment] on model [App\Models\Order].
    - generic [ref=e84]:
      - complementary [ref=e85]:
        - generic [ref=e86]:
          - button "Expand vendor frames" [ref=e88] [cursor=pointer]:
            - generic [ref=e89]:
              - img [ref=e90]
              - img [ref=e92]
            - text: Expand vendor frames
          - list [ref=e95]:
            - listitem [ref=e96] [cursor=pointer]:
              - text: 10 vendor frames
              - img [ref=e97]
            - listitem [ref=e99]:
              - generic [ref=e101]:
                - generic [ref=e102]: App
                - generic [ref=e103]: \
                - generic [ref=e104]: Http
                - generic [ref=e105]: \
                - generic [ref=e106]: Controllers
                - generic [ref=e107]: \
                - generic [ref=e108]: PembeliController
                - generic [ref=e109]: ": 174"
              - generic [ref=e110]: showOrder
            - listitem [ref=e111]
            - listitem [ref=e112] [cursor=pointer]:
              - text: 6 vendor frames
              - img [ref=e113]
            - listitem [ref=e115] [cursor=pointer]:
              - generic [ref=e117]:
                - generic [ref=e118]: App
                - generic [ref=e119]: \
                - generic [ref=e120]: Http
                - generic [ref=e121]: \
                - generic [ref=e122]: Middleware
                - generic [ref=e123]: \
                - generic [ref=e124]: RoleMiddleware
                - generic [ref=e125]: ": 26"
              - generic [ref=e126]: handle
            - listitem [ref=e127] [cursor=pointer]:
              - text: 40 vendor frames
              - img [ref=e128]
            - listitem [ref=e130] [cursor=pointer]:
              - generic [ref=e132]:
                - generic [ref=e133]: C:\laragon\www\Toko_Kita\public\index
                - generic [ref=e134]: .php
                - generic [ref=e135]: ": 52"
              - generic [ref=e136]: require_once
            - listitem [ref=e137] [cursor=pointer]:
              - text: 1 vendor frame
              - img [ref=e138]
      - generic [ref=e140]:
        - 'link "C:\\laragon\\www\\Toko_Kita\\app\\Http\\Controllers\\PembeliController .php : 174" [ref=e142] [cursor=pointer]':
          - /url: phpstorm://open?file=C%3A%5Claragon%5Cwww%5CToko_Kita%5Capp%5CHttp%5CControllers%5CPembeliController.php&line=174
          - generic [ref=e143]:
            - generic [ref=e144]: C:\laragon\www\Toko_Kita\app\Http\Controllers\PembeliController
            - generic [ref=e145]: .php
            - generic [ref=e146]: ": 174"
        - main [ref=e147]:
          - navigation [ref=e148]:
            - generic [ref=e149]:
              - paragraph [ref=e150]: "159"
              - paragraph [ref=e151]: "160"
              - paragraph [ref=e152]: "161"
              - paragraph [ref=e153]: "162"
              - paragraph [ref=e154]: "163"
              - paragraph [ref=e155]: "164"
              - paragraph [ref=e156]: "165"
              - paragraph [ref=e157]: "166"
              - paragraph [ref=e158]: "167"
              - paragraph [ref=e159]: "168"
              - paragraph [ref=e160]: "169"
              - paragraph [ref=e161]: "170"
              - paragraph [ref=e162]: "171"
              - paragraph [ref=e163]: "172"
              - paragraph [ref=e164]: "173"
              - paragraph [ref=e165]: "174"
              - paragraph [ref=e166]: "175"
              - paragraph [ref=e167]: "176"
              - paragraph [ref=e168]: "177"
              - paragraph [ref=e169]: "178"
              - paragraph [ref=e170]: "179"
              - paragraph [ref=e171]: "180"
              - paragraph [ref=e172]: "181"
              - paragraph [ref=e173]: "182"
              - paragraph [ref=e174]: "183"
              - paragraph [ref=e175]: "184"
              - paragraph [ref=e176]: "185"
              - paragraph [ref=e177]: "186"
              - paragraph [ref=e178]: "187"
              - paragraph [ref=e179]: "188"
          - code [ref=e182]:
            - generic [ref=e183]:
              - link [ref=e184] [cursor=pointer]:
                - /url: phpstorm://open?file=C%3A%5Claragon%5Cwww%5CToko_Kita%5Capp%5CHttp%5CControllers%5CPembeliController.php&line=159
                - button [ref=e185]:
                  - img [ref=e186]
              - generic [ref=e189]: return redirect()->route('pembeli.dashboard')->with('success', 'Checkout berhasil! Silakan lakukan pembayaran untuk pesanan Anda.');
            - generic [ref=e190]:
              - link [ref=e191] [cursor=pointer]:
                - /url: phpstorm://open?file=C%3A%5Claragon%5Cwww%5CToko_Kita%5Capp%5CHttp%5CControllers%5CPembeliController.php&line=160
                - button [ref=e192]:
                  - img [ref=e193]
              - generic [ref=e196]: "} catch (\\Exception $e) {"
            - generic [ref=e197]:
              - link [ref=e198] [cursor=pointer]:
                - /url: phpstorm://open?file=C%3A%5Claragon%5Cwww%5CToko_Kita%5Capp%5CHttp%5CControllers%5CPembeliController.php&line=161
                - button [ref=e199]:
                  - img [ref=e200]
              - generic [ref=e203]: return redirect()->route('pembeli.cart')->with('error', $e->getMessage());
            - generic [ref=e204]:
              - link [ref=e205] [cursor=pointer]:
                - /url: phpstorm://open?file=C%3A%5Claragon%5Cwww%5CToko_Kita%5Capp%5CHttp%5CControllers%5CPembeliController.php&line=162
                - button [ref=e206]:
                  - img [ref=e207]
              - generic [ref=e209]: "}"
            - generic [ref=e210]:
              - link [ref=e211] [cursor=pointer]:
                - /url: phpstorm://open?file=C%3A%5Claragon%5Cwww%5CToko_Kita%5Capp%5CHttp%5CControllers%5CPembeliController.php&line=163
                - button [ref=e212]:
                  - img [ref=e213]
              - generic [ref=e215]: "}"
            - link [ref=e217] [cursor=pointer]:
              - /url: phpstorm://open?file=C%3A%5Claragon%5Cwww%5CToko_Kita%5Capp%5CHttp%5CControllers%5CPembeliController.php&line=164
              - button [ref=e218]:
                - img [ref=e219]
            - generic [ref=e222]:
              - link [ref=e223] [cursor=pointer]:
                - /url: phpstorm://open?file=C%3A%5Claragon%5Cwww%5CToko_Kita%5Capp%5CHttp%5CControllers%5CPembeliController.php&line=165
                - button [ref=e224]:
                  - img [ref=e225]
              - generic [ref=e228]: // Buyer Dashboard & Orders history
            - generic [ref=e229]:
              - link [ref=e230] [cursor=pointer]:
                - /url: phpstorm://open?file=C%3A%5Claragon%5Cwww%5CToko_Kita%5Capp%5CHttp%5CControllers%5CPembeliController.php&line=166
                - button [ref=e231]:
                  - img [ref=e232]
              - generic [ref=e235]: public function dashboard()
            - generic [ref=e236]:
              - link [ref=e237] [cursor=pointer]:
                - /url: phpstorm://open?file=C%3A%5Claragon%5Cwww%5CToko_Kita%5Capp%5CHttp%5CControllers%5CPembeliController.php&line=167
                - button [ref=e238]:
                  - img [ref=e239]
              - generic [ref=e242]: "{"
            - generic [ref=e243]:
              - link [ref=e244] [cursor=pointer]:
                - /url: phpstorm://open?file=C%3A%5Claragon%5Cwww%5CToko_Kita%5Capp%5CHttp%5CControllers%5CPembeliController.php&line=168
                - button [ref=e245]:
                  - img [ref=e246]
              - generic [ref=e249]: $orders = Order::where('buyer_id', Auth::id())->with('store')->orderBy('created_at', 'desc')->paginate(10);
            - generic [ref=e250]:
              - link [ref=e251] [cursor=pointer]:
                - /url: phpstorm://open?file=C%3A%5Claragon%5Cwww%5CToko_Kita%5Capp%5CHttp%5CControllers%5CPembeliController.php&line=169
                - button [ref=e252]:
                  - img [ref=e253]
              - generic [ref=e256]: return view('pembeli.dashboard', compact('orders'));
            - generic [ref=e257]:
              - link [ref=e258] [cursor=pointer]:
                - /url: phpstorm://open?file=C%3A%5Claragon%5Cwww%5CToko_Kita%5Capp%5CHttp%5CControllers%5CPembeliController.php&line=170
                - button [ref=e259]:
                  - img [ref=e260]
              - generic [ref=e262]: "}"
            - link [ref=e264] [cursor=pointer]:
              - /url: phpstorm://open?file=C%3A%5Claragon%5Cwww%5CToko_Kita%5Capp%5CHttp%5CControllers%5CPembeliController.php&line=171
              - button [ref=e265]:
                - img [ref=e266]
            - generic [ref=e269]:
              - link [ref=e270] [cursor=pointer]:
                - /url: phpstorm://open?file=C%3A%5Claragon%5Cwww%5CToko_Kita%5Capp%5CHttp%5CControllers%5CPembeliController.php&line=172
                - button [ref=e271]:
                  - img [ref=e272]
              - generic [ref=e275]: public function showOrder($id)
            - generic [ref=e276]:
              - link [ref=e277] [cursor=pointer]:
                - /url: phpstorm://open?file=C%3A%5Claragon%5Cwww%5CToko_Kita%5Capp%5CHttp%5CControllers%5CPembeliController.php&line=173
                - button [ref=e278]:
                  - img [ref=e279]
              - generic [ref=e282]: "{"
            - generic [ref=e283]:
              - link [ref=e284] [cursor=pointer]:
                - /url: phpstorm://open?file=C%3A%5Claragon%5Cwww%5CToko_Kita%5Capp%5CHttp%5CControllers%5CPembeliController.php&line=174
                - button [ref=e285]:
                  - img [ref=e286]
              - generic [ref=e289]: $order = Order::where('buyer_id', Auth::id())->with(['store', 'items', 'items.product', 'items.variant', 'payment', 'orderReturn', 'trackings'])->findOrFail($id);
            - generic [ref=e290]:
              - link [ref=e291] [cursor=pointer]:
                - /url: phpstorm://open?file=C%3A%5Claragon%5Cwww%5CToko_Kita%5Capp%5CHttp%5CControllers%5CPembeliController.php&line=175
                - button [ref=e292]:
                  - img [ref=e293]
              - generic [ref=e296]: return view('pembeli.order-detail', compact('order'));
            - generic [ref=e297]:
              - link [ref=e298] [cursor=pointer]:
                - /url: phpstorm://open?file=C%3A%5Claragon%5Cwww%5CToko_Kita%5Capp%5CHttp%5CControllers%5CPembeliController.php&line=176
                - button [ref=e299]:
                  - img [ref=e300]
              - generic [ref=e302]: "}"
            - link [ref=e304] [cursor=pointer]:
              - /url: phpstorm://open?file=C%3A%5Claragon%5Cwww%5CToko_Kita%5Capp%5CHttp%5CControllers%5CPembeliController.php&line=177
              - button [ref=e305]:
                - img [ref=e306]
            - generic [ref=e309]:
              - link [ref=e310] [cursor=pointer]:
                - /url: phpstorm://open?file=C%3A%5Claragon%5Cwww%5CToko_Kita%5Capp%5CHttp%5CControllers%5CPembeliController.php&line=178
                - button [ref=e311]:
                  - img [ref=e312]
              - generic [ref=e315]: // Payment proof upload
            - generic [ref=e316]:
              - link [ref=e317] [cursor=pointer]:
                - /url: phpstorm://open?file=C%3A%5Claragon%5Cwww%5CToko_Kita%5Capp%5CHttp%5CControllers%5CPembeliController.php&line=179
                - button [ref=e318]:
                  - img [ref=e319]
              - generic [ref=e322]: public function uploadPayment(\App\Http\Requests\PaymentStoreRequest $request, $id)
            - generic [ref=e323]:
              - link [ref=e324] [cursor=pointer]:
                - /url: phpstorm://open?file=C%3A%5Claragon%5Cwww%5CToko_Kita%5Capp%5CHttp%5CControllers%5CPembeliController.php&line=180
                - button [ref=e325]:
                  - img [ref=e326]
              - generic [ref=e329]: "{"
            - generic [ref=e330]:
              - link [ref=e331] [cursor=pointer]:
                - /url: phpstorm://open?file=C%3A%5Claragon%5Cwww%5CToko_Kita%5Capp%5CHttp%5CControllers%5CPembeliController.php&line=181
                - button [ref=e332]:
                  - img [ref=e333]
              - generic [ref=e336]: $order = Order::where('buyer_id', Auth::id())->findOrFail($id);
            - link [ref=e338] [cursor=pointer]:
              - /url: phpstorm://open?file=C%3A%5Claragon%5Cwww%5CToko_Kita%5Capp%5CHttp%5CControllers%5CPembeliController.php&line=182
              - button [ref=e339]:
                - img [ref=e340]
            - generic [ref=e343]:
              - link [ref=e344] [cursor=pointer]:
                - /url: phpstorm://open?file=C%3A%5Claragon%5Cwww%5CToko_Kita%5Capp%5CHttp%5CControllers%5CPembeliController.php&line=183
                - button [ref=e345]:
                  - img [ref=e346]
              - generic [ref=e349]: $this->paymentService->uploadPaymentProof($order, $request->all(), $request->file('payment_proof'));
            - link [ref=e351] [cursor=pointer]:
              - /url: phpstorm://open?file=C%3A%5Claragon%5Cwww%5CToko_Kita%5Capp%5CHttp%5CControllers%5CPembeliController.php&line=184
              - button [ref=e352]:
                - img [ref=e353]
            - generic [ref=e356]:
              - link [ref=e357] [cursor=pointer]:
                - /url: phpstorm://open?file=C%3A%5Claragon%5Cwww%5CToko_Kita%5Capp%5CHttp%5CControllers%5CPembeliController.php&line=185
                - button [ref=e358]:
                  - img [ref=e359]
              - generic [ref=e362]: return back()->with('success', 'Bukti pembayaran berhasil diunggah. Kami akan segera memverifikasinya.');
            - generic [ref=e363]:
              - link [ref=e364] [cursor=pointer]:
                - /url: phpstorm://open?file=C%3A%5Claragon%5Cwww%5CToko_Kita%5Capp%5CHttp%5CControllers%5CPembeliController.php&line=186
                - button [ref=e365]:
                  - img [ref=e366]
              - generic [ref=e368]: "}"
            - link [ref=e370] [cursor=pointer]:
              - /url: phpstorm://open?file=C%3A%5Claragon%5Cwww%5CToko_Kita%5Capp%5CHttp%5CControllers%5CPembeliController.php&line=187
              - button [ref=e371]:
                - img [ref=e372]
            - generic [ref=e375]:
              - link [ref=e376] [cursor=pointer]:
                - /url: phpstorm://open?file=C%3A%5Claragon%5Cwww%5CToko_Kita%5Capp%5CHttp%5CControllers%5CPembeliController.php&line=188
                - button [ref=e377]:
                  - img [ref=e378]
              - generic [ref=e381]: // Complete order manually
      - generic [ref=e382]:
        - generic [ref=e383]: arguments
        - generic [ref=e384]:
          - generic [ref=e385]:
            - term [ref=e386]:
              - generic [ref=e387]:
                - generic [ref=e388]:
                  - generic "by reference"
                  - text: $id
                - generic [ref=e389]: :string
            - definition [ref=e390]:
              - generic [ref=e391]:
                - code [ref=e394]:
                  - code [ref=e396]: "\"103\""
                - button "Copy to clipboard" [ref=e398] [cursor=pointer]:
                  - img [ref=e399]
          - generic [ref=e401]:
            - term [ref=e402]:
              - generic [ref=e403]:
                - generic [ref=e404]:
                  - generic "by reference"
                  - text: $columns
                - generic [ref=e405]: :array
            - definition [ref=e406]:
              - generic [ref=e407]:
                - code [ref=e410]:
                  - code [ref=e412]: "[ \"*\" ]"
                - button "Copy to clipboard" [ref=e414] [cursor=pointer]:
                  - img [ref=e415]
    - generic [ref=e418]:
      - navigation [ref=e419]:
        - list [ref=e421]:
          - listitem [ref=e422]:
            - link "App" [ref=e423] [cursor=pointer]:
              - /url: "#context-app"
            - list [ref=e424]:
              - listitem [ref=e425]:
                - link "Routing" [ref=e426] [cursor=pointer]:
                  - /url: "#context-app-routing"
                  - img [ref=e428]
                  - generic [ref=e430]: Routing
          - listitem [ref=e431]:
            - link "Request" [ref=e432] [cursor=pointer]:
              - /url: "#context-request"
            - list [ref=e433]:
              - listitem [ref=e434]:
                - link "Browser" [ref=e435] [cursor=pointer]:
                  - /url: "#context-request-browser"
                  - img [ref=e437]
                  - generic [ref=e439]: Browser
              - listitem [ref=e440]:
                - link "Headers" [ref=e441] [cursor=pointer]:
                  - /url: "#context-request-headers"
                  - img [ref=e443]
                  - generic [ref=e445]: Headers
              - listitem [ref=e446]:
                - link "Body" [ref=e447] [cursor=pointer]:
                  - /url: "#context-request-body"
                  - img [ref=e449]
                  - generic [ref=e451]: Body
          - listitem [ref=e452]:
            - link "Context" [ref=e453] [cursor=pointer]:
              - /url: "#context-context"
            - list [ref=e454]:
              - listitem [ref=e455]:
                - link "User" [ref=e456] [cursor=pointer]:
                  - /url: "#context-user-user"
                  - img [ref=e458]
                  - generic [ref=e460]: User
              - listitem [ref=e461]:
                - link "Versions" [ref=e462] [cursor=pointer]:
                  - /url: "#context-context-versions"
                  - img [ref=e464]
                  - generic [ref=e466]: Versions
      - generic [ref=e467]:
        - generic [ref=e468]:
          - heading "App" [level=2] [ref=e469]
          - generic [ref=e471]:
            - heading "Routing" [level=1] [ref=e472]:
              - text: Routing
              - img [ref=e474]
            - generic [ref=e476]:
              - generic [ref=e477]:
                - term [ref=e478]: Controller
                - definition [ref=e479]:
                  - generic [ref=e480]:
                    - code [ref=e483]: App\Http\Controllers\PembeliController@showOrder
                    - button "Copy to clipboard" [ref=e485] [cursor=pointer]:
                      - img [ref=e486]
              - generic [ref=e488]:
                - term [ref=e489]: Route name
                - definition [ref=e490]:
                  - generic [ref=e491]:
                    - code [ref=e494]: pembeli.order.show
                    - button "Copy to clipboard" [ref=e496] [cursor=pointer]:
                      - img [ref=e497]
              - generic [ref=e499]:
                - term [ref=e500]: Middleware
                - definition [ref=e501]:
                  - list [ref=e502]:
                    - listitem [ref=e503]:
                      - generic [ref=e504]:
                        - code [ref=e507]: web
                        - button "Copy to clipboard" [ref=e509] [cursor=pointer]:
                          - img [ref=e510]
                    - listitem [ref=e512]:
                      - generic [ref=e513]:
                        - code [ref=e516]: auth
                        - button "Copy to clipboard" [ref=e518] [cursor=pointer]:
                          - img [ref=e519]
                    - listitem [ref=e521]:
                      - generic [ref=e522]:
                        - code [ref=e525]: role:pembeli
                        - button "Copy to clipboard" [ref=e527] [cursor=pointer]:
                          - img [ref=e528]
        - generic [ref=e530]:
          - heading "Request" [level=2] [ref=e531]
          - generic [ref=e532]:
            - generic [ref=e533]:
              - generic [ref=e534]:
                - generic [ref=e535]: http://127.0.0.1:8000/pembeli/order/103
                - generic [ref=e536]: GET
              - generic [ref=e538] [cursor=pointer]:
                - code [ref=e541]:
                  - code [ref=e543]: "curl \"http://127.0.0.1:8000/pembeli/order/103\" \\ -X GET \\ -H 'host: 127.0.0.1:8000' \\ -H 'connection: keep-alive' \\ -H 'sec-ch-ua: \"Not;A=Brand\";v=\"8\", \"Chromium\";v=\"150\", \"Google Chrome\";v=\"150\"' \\ -H 'sec-ch-ua-mobile: ?0' \\ -H 'sec-ch-ua-platform: \"Windows\"' \\ -H 'upgrade-insecure-requests: 1' \\ -H 'user-agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.7827.55 Safari/537.36' \\ -H 'accept-language: en-US' \\ -H 'accept: text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,image/apng,*/*;q=0.8,application/signed-exchange;v=b3;q=0.7' \\ -H 'sec-fetch-site: same-origin' \\ -H 'sec-fetch-mode: navigate' \\ -H 'sec-fetch-user: ?1' \\ -H 'sec-fetch-dest: document' \\ -H 'referer: http://127.0.0.1:8000/pembeli/dashboard' \\ -H 'accept-encoding: gzip, deflate, br, zstd' \\ -H 'cookie: <CENSORED>';"
                - button "Copy to clipboard" [ref=e545]:
                  - img [ref=e546]
                - button [ref=e548]:
                  - img [ref=e549]
            - generic [ref=e551]:
              - heading "Browser" [level=1] [ref=e552]:
                - text: Browser
                - img [ref=e554]
              - generic [ref=e556]:
                - code [ref=e559]: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.7827.55 Safari/537.36
                - button "Copy to clipboard" [ref=e561] [cursor=pointer]:
                  - img [ref=e562]
            - generic [ref=e564]:
              - heading "Headers" [level=1] [ref=e565]:
                - text: Headers
                - img [ref=e567]
              - generic [ref=e569]:
                - generic [ref=e570]:
                  - term [ref=e571]: host
                  - definition [ref=e572]:
                    - generic [ref=e573]:
                      - code [ref=e576]: 127.0.0.1:8000
                      - button "Copy to clipboard" [ref=e578] [cursor=pointer]:
                        - img [ref=e579]
                - generic [ref=e581]:
                  - term [ref=e582]: connection
                  - definition [ref=e583]:
                    - generic [ref=e584]:
                      - code [ref=e587]: keep-alive
                      - button "Copy to clipboard" [ref=e589] [cursor=pointer]:
                        - img [ref=e590]
                - generic [ref=e592]:
                  - term [ref=e593]: sec-ch-ua
                  - definition [ref=e594]:
                    - generic [ref=e595]:
                      - code [ref=e598]: "\"Not;A=Brand\";v=\"8\", \"Chromium\";v=\"150\", \"Google Chrome\";v=\"150\""
                      - button "Copy to clipboard" [ref=e600] [cursor=pointer]:
                        - img [ref=e601]
                - generic [ref=e603]:
                  - term [ref=e604]: sec-ch-ua-mobile
                  - definition [ref=e605]:
                    - generic [ref=e606]:
                      - code [ref=e609]: "?0"
                      - button "Copy to clipboard" [ref=e611] [cursor=pointer]:
                        - img [ref=e612]
                - generic [ref=e614]:
                  - term [ref=e615]: sec-ch-ua-platform
                  - definition [ref=e616]:
                    - generic [ref=e617]:
                      - code [ref=e620]: "\"Windows\""
                      - button "Copy to clipboard" [ref=e622] [cursor=pointer]:
                        - img [ref=e623]
                - generic [ref=e625]:
                  - term [ref=e626]: upgrade-insecure-requests
                  - definition [ref=e627]:
                    - generic [ref=e628]:
                      - code [ref=e631]: "1"
                      - button "Copy to clipboard" [ref=e633] [cursor=pointer]:
                        - img [ref=e634]
                - generic [ref=e636]:
                  - term [ref=e637]: user-agent
                  - definition [ref=e638]:
                    - generic [ref=e639]:
                      - code [ref=e642]: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.7827.55 Safari/537.36
                      - button "Copy to clipboard" [ref=e644] [cursor=pointer]:
                        - img [ref=e645]
                - generic [ref=e647]:
                  - term [ref=e648]: accept-language
                  - definition [ref=e649]:
                    - generic [ref=e650]:
                      - code [ref=e653]: en-US
                      - button "Copy to clipboard" [ref=e655] [cursor=pointer]:
                        - img [ref=e656]
                - generic [ref=e658]:
                  - term [ref=e659]: accept
                  - definition [ref=e660]:
                    - generic [ref=e661]:
                      - code [ref=e664]: text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,image/apng,*/*;q=0.8,application/signed-exchange;v=b3;q=0.7
                      - button "Copy to clipboard" [ref=e666] [cursor=pointer]:
                        - img [ref=e667]
                - generic [ref=e669]:
                  - term [ref=e670]: sec-fetch-site
                  - definition [ref=e671]:
                    - generic [ref=e672]:
                      - code [ref=e675]: same-origin
                      - button "Copy to clipboard" [ref=e677] [cursor=pointer]:
                        - img [ref=e678]
                - generic [ref=e680]:
                  - term [ref=e681]: sec-fetch-mode
                  - definition [ref=e682]:
                    - generic [ref=e683]:
                      - code [ref=e686]: navigate
                      - button "Copy to clipboard" [ref=e688] [cursor=pointer]:
                        - img [ref=e689]
                - generic [ref=e691]:
                  - term [ref=e692]: sec-fetch-user
                  - definition [ref=e693]:
                    - generic [ref=e694]:
                      - code [ref=e697]: "?1"
                      - button "Copy to clipboard" [ref=e699] [cursor=pointer]:
                        - img [ref=e700]
                - generic [ref=e702]:
                  - term [ref=e703]: sec-fetch-dest
                  - definition [ref=e704]:
                    - generic [ref=e705]:
                      - code [ref=e708]: document
                      - button "Copy to clipboard" [ref=e710] [cursor=pointer]:
                        - img [ref=e711]
                - generic [ref=e713]:
                  - term [ref=e714]: referer
                  - definition [ref=e715]:
                    - generic [ref=e716]:
                      - code [ref=e719]: http://127.0.0.1:8000/pembeli/dashboard
                      - button "Copy to clipboard" [ref=e721] [cursor=pointer]:
                        - img [ref=e722]
                - generic [ref=e724]:
                  - term [ref=e725]: accept-encoding
                  - definition [ref=e726]:
                    - generic [ref=e727]:
                      - code [ref=e730]: gzip, deflate, br, zstd
                      - button "Copy to clipboard" [ref=e732] [cursor=pointer]:
                        - img [ref=e733]
                - generic [ref=e735]:
                  - term [ref=e736]: cookie
                  - definition [ref=e737]:
                    - generic [ref=e738]:
                      - code [ref=e741]: <CENSORED>
                      - button "Copy to clipboard" [ref=e743] [cursor=pointer]:
                        - img [ref=e744]
            - generic [ref=e746]:
              - heading "Body" [level=1] [ref=e747]:
                - text: Body
                - img [ref=e749]
              - generic [ref=e751]:
                - code [ref=e754]: "[]"
                - button "Copy to clipboard" [ref=e756] [cursor=pointer]:
                  - img [ref=e757]
        - generic [ref=e759]:
          - heading "Context" [level=2] [ref=e760]
          - generic [ref=e761]:
            - generic [ref=e762]:
              - heading "User" [level=1] [ref=e763]:
                - text: User
                - img [ref=e765]
              - generic [ref=e767]:
                - img "adi@buyer.com" [ref=e769]
                - generic [ref=e770]:
                  - paragraph [ref=e771]: Adi Nugroho
                  - paragraph [ref=e772]: adi@buyer.com
              - generic [ref=e773] [cursor=pointer]:
                - code [ref=e776]:
                  - code [ref=e778]: "{ \"id\": 5, \"name\": \"Adi Nugroho\", \"email\": \"adi@buyer.com\", \"email_verified_at\": null, \"role\": \"pembeli\", \"is_active\": true, \"phone\": \"08211111110\", \"address\": \"Jl. Merdeka No. 45, Bandung\", \"avatar\": null, \"created_at\": \"2026-07-14T13:29:25.000000Z\", \"updated_at\": \"2026-07-14T13:29:25.000000Z\" }"
                - button "Copy to clipboard" [ref=e780]:
                  - img [ref=e781]
                - button [ref=e783]:
                  - img [ref=e784]
            - generic [ref=e786]:
              - heading "Versions" [level=1] [ref=e787]:
                - text: Versions
                - img [ref=e789]
              - generic [ref=e791]:
                - generic [ref=e792]:
                  - term [ref=e793]: Php Version
                  - definition [ref=e794]:
                    - generic [ref=e795]:
                      - code [ref=e798]: 8.1.10
                      - button "Copy to clipboard" [ref=e800] [cursor=pointer]:
                        - img [ref=e801]
                - generic [ref=e803]:
                  - term [ref=e804]: Laravel Version
                  - definition [ref=e805]:
                    - generic [ref=e806]:
                      - code [ref=e809]: 10.50.2
                      - button "Copy to clipboard" [ref=e811] [cursor=pointer]:
                        - img [ref=e812]
                - generic [ref=e814]:
                  - term [ref=e815]: Laravel Locale
                  - definition [ref=e816]:
                    - generic [ref=e817]:
                      - code [ref=e820]: en
                      - button "Copy to clipboard" [ref=e822] [cursor=pointer]:
                        - img [ref=e823]
                - generic [ref=e825]:
                  - term [ref=e826]: Laravel Config Cached
                  - definition [ref=e827]:
                    - generic [ref=e828]:
                      - img [ref=e829]
                      - generic [ref=e831]: "false"
                - generic [ref=e832]:
                  - term [ref=e833]: App Debug
                  - definition [ref=e834]:
                    - generic [ref=e835]:
                      - img [ref=e836]
                      - generic [ref=e838]: "true"
                - generic [ref=e839]:
                  - term [ref=e840]: App Env
                  - definition [ref=e841]:
                    - generic [ref=e842]:
                      - code [ref=e845]: local
                      - button "Copy to clipboard" [ref=e847] [cursor=pointer]:
                        - img [ref=e848]
    - generic [ref=e851]:
      - navigation:
        - list [ref=e852]:
          - listitem [ref=e853]:
            - button "5 Queries" [ref=e854] [cursor=pointer]:
              - generic [ref=e855]: "5"
              - generic [ref=e856]: Queries
      - generic [ref=e857]:
        - generic [ref=e858]:
          - generic [ref=e859]:
            - generic [ref=e860]: 9:58:29 PM
            - generic [ref=e861]:
              - img "Runtime" [ref=e862]
              - text: 6.26ms
            - generic [ref=e864]:
              - img "Connection" [ref=e865]
              - text: mysql
          - generic [ref=e868]:
            - generic [ref=e869] [cursor=pointer]:
              - code [ref=e872]:
                - code [ref=e874]: "select * from `users` where `id` = 5 limit 1"
              - button "Copy to clipboard" [ref=e876]:
                - img [ref=e877]
              - button [ref=e879]:
                - img [ref=e880]
            - button "1 query parameter" [ref=e883] [cursor=pointer]:
              - img [ref=e884]
              - text: 1 query parameter
        - generic [ref=e886]:
          - generic [ref=e887]:
            - generic [ref=e888]: 9:58:29 PM
            - generic [ref=e889]:
              - img "Runtime" [ref=e890]
              - text: 1.35ms
            - generic [ref=e892]:
              - img "Connection" [ref=e893]
              - text: mysql
          - generic [ref=e896]:
            - generic [ref=e897] [cursor=pointer]:
              - code [ref=e900]:
                - code [ref=e902]: "select * from `orders` where `buyer_id` = 5 and `orders`.`id` = 103 limit 1"
              - button "Copy to clipboard" [ref=e904]:
                - img [ref=e905]
              - button [ref=e907]:
                - img [ref=e908]
            - button "2 query parameters" [ref=e911] [cursor=pointer]:
              - img [ref=e912]
              - text: 2 query parameters
        - generic [ref=e914]:
          - generic [ref=e915]:
            - generic [ref=e916]: 9:58:29 PM
            - generic [ref=e917]:
              - img "Runtime" [ref=e918]
              - text: 1.2ms
            - generic [ref=e920]:
              - img "Connection" [ref=e921]
              - text: mysql
          - generic [ref=e924] [cursor=pointer]:
            - code [ref=e927]:
              - code [ref=e929]: "select * from `stores` where `stores`.`id` in (1)"
            - button "Copy to clipboard" [ref=e931]:
              - img [ref=e932]
            - button [ref=e934]:
              - img [ref=e935]
        - generic [ref=e937]:
          - generic [ref=e938]:
            - generic [ref=e939]: 9:58:29 PM
            - generic [ref=e940]:
              - img "Runtime" [ref=e941]
              - text: 1.71ms
            - generic [ref=e943]:
              - img "Connection" [ref=e944]
              - text: mysql
          - generic [ref=e947] [cursor=pointer]:
            - code [ref=e950]:
              - code [ref=e952]: "select * from `order_items` where `order_items`.`order_id` in (103)"
            - button "Copy to clipboard" [ref=e954]:
              - img [ref=e955]
            - button [ref=e957]:
              - img [ref=e958]
        - generic [ref=e960]:
          - generic [ref=e961]:
            - generic [ref=e962]: 9:58:29 PM
            - generic [ref=e963]:
              - img "Runtime" [ref=e964]
              - text: 1.27ms
            - generic [ref=e966]:
              - img "Connection" [ref=e967]
              - text: mysql
          - generic [ref=e970] [cursor=pointer]:
            - code [ref=e973]:
              - code [ref=e975]: "select * from `products` where `products`.`id` in (2) and `products`.`deleted_at` is null"
            - button "Copy to clipboard" [ref=e977]:
              - img [ref=e978]
            - button [ref=e980]:
              - img [ref=e981]
    - generic [ref=e984]:
      - list [ref=e985]:
        - listitem [ref=e986]:
          - img [ref=e987]
        - listitem [ref=e995]: ·
        - listitem [ref=e996]:
          - link "Source" [ref=e997] [cursor=pointer]:
            - /url: https://github.com/spatie/laravel-ignition
        - listitem [ref=e998]: ·
        - listitem [ref=e999]:
          - link "Docs" [ref=e1000] [cursor=pointer]:
            - /url: https://flareapp.io/docs/ignition/introducing-ignition/overview
        - listitem [ref=e1001]: ·
        - listitem [ref=e1002]:
          - link "Laravel" [ref=e1003] [cursor=pointer]:
            - /url: https://laravel.com
      - paragraph [ref=e1005]:
        - text: Ignition is built by
        - link "Flare" [ref=e1006] [cursor=pointer]:
          - /url: https://flareapp.io/?utm_campaign=ignition&utm_source=ignition
          - img [ref=e1007]
          - text: Flare
        - text: ", the Laravel error reporting service."
```

# Test source

```ts
  6   |   const testProductName = 'Produk Test E2E Playwright ' + Date.now();
  7   |   const testProductPrice = '120000';
  8   |   const testProductStock = '25';
  9   | 
  10  |   test('Seller product CRUD management', async ({ page }) => {
  11  |     // 1. Login as Seller
  12  |     await page.goto('/login');
  13  |     await page.fill('#email', 'budi@seller.com');
  14  |     await page.fill('#password', 'password');
  15  |     await page.click('button[type="submit"]');
  16  |     await expect(page).toHaveURL(/\/penjual\/dashboard/);
  17  | 
  18  |     // 2. Go to product index and click Create Product
  19  |     await page.goto('/penjual/products');
  20  |     await page.click('a:has-text("Tambah Produk Baru")');
  21  |     await expect(page).toHaveURL(/\/penjual\/products\/create/);
  22  | 
  23  |     // 3. Fill product details
  24  |     await page.fill('[name="name"]', testProductName);
  25  |     await page.selectOption('[name="category_id"]', { index: 1 }); // select first category (Elektronik)
  26  |     await page.fill('[name="description"]', 'Ini adalah deskripsi produk pengujian otomatis end-to-end.');
  27  |     await page.fill('[name="price"]', testProductPrice);
  28  |     await page.fill('[name="stock"]', testProductStock);
  29  |     await page.fill('[name="discount"]', '10'); // 10% discount
  30  | 
  31  |     // Submit form
  32  |     await page.click('button:has-text("Daftarkan Produk")');
  33  | 
  34  |     // 4. Verify created product on listings
  35  |     await expect(page).toHaveURL(/\/penjual\/products/);
  36  |     await expect(page.locator('.alert-success')).toContainText('Produk berhasil ditambahkan');
  37  | 
  38  |     // Search for the product
  39  |     await page.fill('input[name="search"]', testProductName);
  40  |     await page.press('input[name="search"]', 'Enter');
  41  |     await expect(page.locator('tbody')).toContainText(testProductName);
  42  | 
  43  |     // 5. View Product Details
  44  |     await page.click('a[title="Detail Produk"]');
  45  |     await expect(page.locator('h1')).toContainText(testProductName);
  46  |     await expect(page.locator('body')).toContainText('Budi Jaya Elektronik');
  47  |     await expect(page.locator('body')).toContainText('25 unit'); // stock
  48  | 
  49  |     // Go back and edit
  50  |     await page.click('a:has-text("Kembali ke Daftar")');
  51  |     await page.fill('input[name="search"]', testProductName);
  52  |     await page.press('input[name="search"]', 'Enter');
  53  |     
  54  |     // 6. Update Product details
  55  |     await page.click('a[title="Ubah Produk"]');
  56  |     await page.fill('[name="price"]', '150000'); // update price
  57  |     await page.fill('[name="stock"]', '30'); // update stock
  58  |     await page.click('button:has-text("Simpan Perubahan")');
  59  |     
  60  |     await expect(page).toHaveURL(/\/penjual\/products/);
  61  |     await expect(page.locator('.alert-success')).toContainText('Produk berhasil diperbarui');
  62  |   });
  63  | 
  64  |   test('Buyer catalog, cart, checkout, payment, order completion, and review', async ({ page }) => {
  65  |     // Gunakan produk dari seed data yang sudah ada dan TIDAK memiliki varian
  66  |     // agar form add-to-cart tidak memerlukan pemilihan varian (required)
  67  |     const seededProductName = 'Powerbank 10000mAh Fast Charging';
  68  | 
  69  |     // 1. Login as Buyer
  70  |     await page.goto('/login');
  71  |     await page.fill('#email', 'adi@buyer.com');
  72  |     await page.fill('#password', 'password');
  73  |     await page.click('button[type="submit"]');
  74  |     await expect(page).toHaveURL(/\/pembeli\/dashboard/);
  75  | 
  76  |     // 2. Browse products in home catalog
  77  |     await page.goto('/');
  78  |     await page.fill('input[name="search"]', seededProductName);
  79  |     await page.press('input[name="search"]', 'Enter');
  80  |     // h3 tidak ada link — klik tombol 'Detail' di dalam card produk
  81  |     await page.click(`.product-card:has(.product-name:has-text("${seededProductName}")) a:has-text("Detail")`);
  82  |     // Tunggu navigasi ke halaman detail produk selesai
  83  |     await page.waitForURL(/\/product\//);
  84  | 
  85  |     // 3. Add to Cart — quantity input is type="number" with id="quantity"
  86  |     // Wait for the purchase form to be visible (only shown for pembeli role)
  87  |     await expect(page.locator('#quantity')).toBeVisible();
  88  |     await page.fill('#quantity', '2');
  89  |     await page.click('button:has-text("Masukkan Keranjang")');
  90  |     await expect(page).toHaveURL(/\/cart/);
  91  |     await expect(page.locator('.alert-success')).toContainText('Produk berhasil ditambahkan ke keranjang');
  92  | 
  93  |     // 4. Checkout Order
  94  |     await page.fill('textarea[name="shipping_address"]', 'Jl. Sukajadi No. 123, Sukajadi, Kota Bandung');
  95  |     await page.selectOption('select[name="shipping_courier"]', 'JNE');
  96  |     await page.click('button:has-text("Proses Checkout")');
  97  | 
  98  |     // Verify order in buyer dashboard
  99  |     await expect(page).toHaveURL(/\/pembeli\/dashboard/);
  100 |     await expect(page.locator('.alert-success')).toContainText('Checkout berhasil');
  101 | 
  102 |     // 5. Open order detail and upload fake payment proof
  103 |     // Link di dashboard buyer: tombol 'Detail' (bukan 'Detail Pesanan')
  104 |     await page.click('a:has-text("Detail") >> nth=0');
  105 |     await page.waitForURL(/\/pembeli\/order\//);
> 106 |     await page.selectOption('select[name="payment_method"]', 'Transfer Bank Mandiri');
      |                ^ Error: page.selectOption: Test timeout of 30000ms exceeded.
  107 |     // Input amount adalah readonly — tidak perlu di-fill, nilai sudah otomatis dari grand_total
  108 |     
  109 |     // Create a dummy image for upload
  110 |     const dummyFilePath = path.join(process.cwd(), 'tests', 'dummy.png');
  111 |     // Ensure the folder exists
  112 |     const fs = require('fs');
  113 |     if (!fs.existsSync(path.dirname(dummyFilePath))) {
  114 |         fs.mkdirSync(path.dirname(dummyFilePath), { recursive: true });
  115 |     }
  116 |     fs.writeFileSync(dummyFilePath, 'dummy content');
  117 |     
  118 |     await page.setInputFiles('input[name="payment_proof"]', dummyFilePath);
  119 |     await page.click('button:has-text("Unggah Bukti Pembayaran")');
  120 |     await expect(page.locator('.alert-success')).toContainText('Bukti pembayaran berhasil diunggah');
  121 | 
  122 |     // Get order ID from current URL
  123 |     const url = page.url();
  124 |     const orderId = url.substring(url.lastIndexOf('/') + 1);
  125 | 
  126 |     // Logout buyer
  127 |     await page.click('button:has-text("Keluar")');
  128 | 
  129 |     // 6. Admin verify payment (reconciliation)
  130 |     await page.goto('/login');
  131 |     await page.fill('#email', 'admin@tokokita.com');
  132 |     await page.fill('#password', 'password');
  133 |     await page.click('button[type="submit"]');
  134 |     await page.goto('/admin/payments');
  135 |     
  136 |     // Find our payment and verify it
  137 |     await page.click(`form[action*="/payments/"][action*="/verify"] button >> nth=0`);
  138 |     await expect(page.locator('.alert-success')).toContainText('Pembayaran berhasil diverifikasi');
  139 |     await page.click('button:has-text("Logout")');
  140 | 
  141 |     // 7. Seller ship order
  142 |     await page.goto('/login');
  143 |     await page.fill('#email', 'budi@seller.com');
  144 |     await page.fill('#password', 'password');
  145 |     await page.click('button[type="submit"]');
  146 |     await page.goto('/penjual/orders');
  147 |     
  148 |     // Process Order
  149 |     await page.click(`a[href*="/penjual/orders/"] >> nth=0`);
  150 |     await page.click('button:has-text("Proses Pesanan")');
  151 |     await expect(page.locator('.alert-success')).toContainText('Status pesanan berhasil diperbarui');
  152 |     
  153 |     // Ship Order
  154 |     await page.fill('input[name="shipping_receipt_number"]', 'JNE1234567890');
  155 |     await page.click('button:has-text("Kirim Pesanan")');
  156 |     await expect(page.locator('.alert-success')).toContainText('Nomor resi pengiriman berhasil dimasukkan');
  157 |     // Seller logout: sidebar menggunakan button 'Logout'
  158 |     await page.click('button:has-text("Logout")');
  159 | 
  160 |     // 8. Buyer complete order
  161 |     await page.goto('/login');
  162 |     await page.fill('#email', 'adi@buyer.com');
  163 |     await page.fill('#password', 'password');
  164 |     await page.click('button[type="submit"]');
  165 |     await page.goto(`/pembeli/order/${orderId}`);
  166 |     
  167 |     // Teks button di order-detail: 'Konfirmasi Pesanan Diterima'
  168 |     await page.click('button:has-text("Konfirmasi Pesanan Diterima")');
  169 |     await expect(page.locator('.alert-success')).toContainText('Pesanan selesai');
  170 | 
  171 |     // 9. Buyer write review
  172 |     // select rating dengan ID dinamis berdasar item, gunakan name selector
  173 |     await page.selectOption('select[name="rating"]', '5');
  174 |     // comment di order-detail adalah type="text" bukan textarea
  175 |     await page.fill('input[name="comment"]', 'Barang sangat bagus, pengiriman super cepat! Mantap!');
  176 |     await page.click('button:has-text("Kirim Ulasan")');
  177 |     await expect(page.locator('.alert-success')).toContainText('Ulasan berhasil dikirim');
  178 | 
  179 |     // Logout buyer
  180 |     await page.click('button:has-text("Keluar")');
  181 | 
  182 |     // 10. Admin moderate review
  183 |     await page.goto('/login');
  184 |     await page.fill('#email', 'admin@tokokita.com');
  185 |     await page.fill('#password', 'password');
  186 |     await page.click('button[type="submit"]');
  187 |     await page.goto('/admin/reviews');
  188 |     
  189 |     // Approve / moderate review
  190 |     await page.click(`form[action*="/admin/reviews/"][action*="/moderate"] button >> nth=0`);
  191 |     await expect(page.locator('.alert-success')).toContainText('Status moderasi ulasan berhasil diperbarui');
  192 |   });
  193 | 
  194 | });
  195 | 
```