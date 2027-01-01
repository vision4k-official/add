<?php
$mac  = htmlspecialchars($_GET["mac"] ?? "", ENT_QUOTES);
$plan = htmlspecialchars($_GET["plan"] ?? "", ENT_QUOTES);
$jsMac  = json_encode((string)($_GET["mac"] ?? ""),  JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
$jsPlan = json_encode((string)($_GET["plan"] ?? ""), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
$jsLang = json_encode((string)($_GET["lang"] ?? ""), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Vision 4K - Payment</title>
<style>
  *{box-sizing:border-box}
  body{font-family:Arial,sans-serif;background:#0f1220;color:#fff;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0;padding:16px 0}
  .box{background:#1a1f36;padding:24px;border-radius:14px;width:92%;max-width:400px}
  .top{display:flex;justify-content:flex-end;margin-bottom:6px}
  #lang{background:#0f1220;color:#fff;border:1px solid #333a5c;border-radius:10px;padding:8px 10px;font-size:14px}
  h2{margin:6px 0 4px;text-align:center}
  .meta{color:#aab;font-size:14px;text-align:center;margin:6px 0 14px}
  .lbl{display:block;font-weight:bold;font-size:14px;margin:12px 0 4px}
  .lbl .req{color:#ff8a8a;margin-left:4px}
  .hint{color:#aab;font-size:12.5px;margin:0 0 6px}
  input{width:100%;padding:12px;margin:2px 0 10px;border-radius:10px;border:2px solid #4b5aa0;background:#0f1220;color:#fff;font-size:15px}
  input:focus{outline:none;border-color:#3dd6f5}
  button{width:100%;padding:14px;margin:6px 0;border:0;border-radius:10px;font-size:16px;font-weight:bold;cursor:pointer;background:#26a17b;color:#fff}
  #msg{color:#ff8a8a;min-height:20px;font-size:14px;text-align:center}
  .how{margin:12px 0 4px;padding:12px;border-radius:10px;background:#12172b;border:1px solid #2b3358;font-size:13.5px;line-height:1.5;color:#cfd5ee}
  .how b{color:#fff}.how ol{margin:8px 0 0;padding-inline-start:22px}.how li{margin:5px 0}
  .tip{margin:10px 0 4px;padding:11px 12px;border-radius:10px;background:rgba(61,214,245,.10);border:1px solid rgba(61,214,245,.35);color:#cfeffa;font-size:13px;line-height:1.45}
  .tip b{color:#fff}
  .tv{margin-top:8px;color:#8fe3b3;font-size:13px}
  [dir=rtl]{text-align:right}
</style>
</head>
<body>
<div class="box" id="box">
  <div class="top">
    <select id="lang" aria-label="Language">
      <option value="en">English</option><option value="sq">Shqip</option><option value="es">Español</option><option value="mx">Español (México)</option>
      <option value="de">Deutsch</option><option value="ar">العربية</option><option value="it">Italiano</option>
      <option value="fr">Français</option><option value="ro">Română</option><option value="pt">Português</option>
      <option value="tr">Türkçe</option><option value="nl">Nederlands</option><option value="pl">Polski</option>
      <option value="ru">Русский</option><option value="el">Ελληνικά</option><option value="sv">Svenska</option>
    </select>
  </div>
  <h2 data-i="title">Activate your device</h2>
  <p class="meta"><span data-i="mac">Device MAC</span>: <?= $mac ?><br><span data-i="plan">Plan</span>: <span id="planName"><?= $plan ?></span></p>

  <label class="lbl" for="em"><span data-i="s1">Step 1: Enter your email</span><span class="req" data-i="req">(required)</span></label>
  <p class="hint" data-i="s1h">Required. Your receipt and activation confirmation are sent to this email.</p>
  <input id="em" type="email" placeholder="name@example.com" required autocomplete="email">

  <label class="lbl"><span data-i="s2">Step 2: Choose how to pay</span></label>
  <button id="payBtn" onclick="pay('usdt')" data-i="btn" style="background:#f0b90b;color:#111;font-size:19px">Pay with Binance</button>
  <p class="hint" style="text-align:center;margin:2px 0" data-i="sub">You pay in USDT (BEP20). Other crypto wallets work too.</p>
  <div id="msg"></div>


  <div class="how"><b data-i="howT">Paying with Binance</b>
    <ol>
      <li data-i="h1">Enter your email above (required, for your receipt).</li>
      <li data-i="h2">Press the yellow button. A payment page opens with an address, a QR code and the exact amount.</li>
      <li data-i="h3">Open Binance (or any crypto wallet), then Withdraw, then choose USDT.</li>
      <li data-i="h4">Network: BEP20 (BSC). Address: scan the QR code or copy the address from the payment page.</li>
      <li data-i="h5">Receive amount: must be the amount shown, or slightly more (+0.05 USDT).</li>
      <li data-i="h6">Confirm. Your device is activated automatically within a few minutes.</li>
    </ol>
    <div class="tv" data-i="tv">On a TV? Scan the QR code on the payment page with your phone to get the address.</div>
  </div>
  <div class="tip" data-i="tip"><b>Tip:</b> exchanges like Binance deduct a small withdrawal fee, and a smaller amount may not activate automatically. Binance also requires a minimum withdrawal of 5 USDT.</div>
  <p style="text-align:center;margin:12px 0 0"><a id="tgBtn" href="https://t.me/vision4k_support" target="_blank" rel="noopener" style="color:#4fb3f0;font-size:14px" data-i="tgBtn">Need help? Chat with us on Telegram</a></p>
</div>
<script>
var MAC = <?= $jsMac ?>, PLAN = <?= $jsPlan ?>, LANG_Q = <?= $jsLang ?>;
var T = {
 en:{title:"Pay with Binance",mac:"Device MAC",plan:"Plan",s1:"Step 1: Enter your email",req:"(required)",s1h:"Required. Your receipt and activation confirmation are sent to this email.",s2:"Step 2: Press the button","sub":"You pay in USDT (BEP20). Other crypto wallets work too.",btn:"Pay with Binance",howT:"Follow these steps in order",
  h1:"Enter your email above (required, for your receipt).",h2:"Press the yellow button. A payment page opens with an address, a QR code and the exact amount.",h3:"Open Binance (or any crypto wallet), then Withdraw, then choose USDT.",h4:"Network: BEP20 (BSC). Address: scan the QR code or copy the address from the payment page.",h5:"Receive amount: must be the amount shown, or slightly more (+0.05 USDT).",h6:"Confirm. Your device is activated automatically within a few minutes.",
  tv:"On a TV? Scan the QR code on the payment page with your phone to get the address.",tip:"<b>Tip:</b> exchanges like Binance deduct a small withdrawal fee, and a smaller amount may not activate automatically. Binance also requires a minimum withdrawal of 5 USDT.",
  bad:"Please enter a valid email to receive your receipt.",busy:"Creating payment...",err:"Error: ",try_:"please try again",net:"Connection error. Please try again.",
  p:{"6m":"6 Months","12m":"12 Months","life":"Lifetime","3m":"3 Months","1m":"1 Month"}},
 sq:{title:"Paguaj me Binance",mac:"MAC e pajisjes",plan:"Plani",s1:"Hapi 1: Shkruaj emailin tënd",req:"(i detyrueshëm)",s1h:"I detyrueshëm. Fatura dhe konfirmimi i aktivizimit dërgohen te ky email.",s2:"Hapi 2: Shtyp butonin","sub":"Paguan në USDT (BEP20). Funksionojnë edhe portofolet e tjera kripto.",btn:"Paguaj me Binance",howT:"Ndiq hapat me radhë",
  h1:"Shkruaj emailin më sipër (i detyrueshëm, për faturën).",h2:"Shtyp butonin e verdhë. Hapet një faqe pagese me adresën, një kod QR dhe shumën e saktë.",h3:"Hap Binance (ose çdo portofol kripto), pastaj Withdraw, pastaj zgjidh USDT.",h4:"Rrjeti: BEP20 (BSC). Adresa: skano kodin QR ose kopjo adresën nga faqja e pagesës.",h5:"Shuma që mbërrin (Receive amount): aq sa shfaqet, ose pak më shumë (+0.05 USDT).",h6:"Konfirmo. Pajisja aktivizohet automatikisht brenda disa minutash.",
  tv:"Je në TV? Skano kodin QR në faqen e pagesës me telefonin për të marrë adresën.",tip:"<b>Këshillë:</b> bursat si Binance heqin një tarifë të vogël tërheqjeje, dhe një shumë më e vogël mund të mos aktivizohet automatikisht. Binance kërkon edhe një tërheqje minimale prej 5 USDT.",
  bad:"Shkruaj një email të vlefshëm për të marrë faturën.",busy:"Po krijohet pagesa...",err:"Gabim: ",try_:"provo përsëri",net:"Gabim lidhjeje. Provo përsëri.",
  p:{"6m":"6 muaj","12m":"12 muaj","life":"Lifetime","3m":"3 muaj","1m":"1 muaj"}},
 es:{title:"Pagar con Binance",mac:"MAC del dispositivo",plan:"Plan",s1:"Paso 1: Escribe tu email",req:"(obligatorio)",s1h:"Obligatorio. Tu recibo y la confirmación de activación se envían a este email.",s2:"Paso 2: Pulsa el botón","sub":"Pagas en USDT (BEP20). También sirven otras billeteras cripto.",btn:"Pagar con Binance",howT:"Sigue estos pasos en orden",
  h1:"Escribe tu email arriba (obligatorio, para tu recibo).",h2:"Pulsa el botón amarillo. Se abre una página de pago con una dirección, un código QR y el importe exacto.",h3:"Abre Binance (o cualquier billetera cripto), luego Retirar y elige USDT.",h4:"Red: BEP20 (BSC). Dirección: escanea el código QR o copia la dirección de la página de pago.",h5:"Cantidad a recibir: debe ser el importe mostrado, o un poco más (+0.05 USDT).",h6:"Confirma. Tu dispositivo se activa automáticamente en unos minutos.",
  tv:"¿En una TV? Escanea el código QR de la página de pago con tu teléfono para obtener la dirección.",tip:"<b>Consejo:</b> los exchanges como Binance descuentan una pequeña comisión de retiro, y un importe menor puede no activarse automáticamente. Binance también exige un retiro mínimo de 5 USDT.",
  bad:"Introduce un email válido para recibir tu recibo.",busy:"Creando el pago...",err:"Error: ",try_:"inténtalo de nuevo",net:"Error de conexión. Inténtalo de nuevo.",
  p:{"6m":"6 meses","12m":"12 meses","life":"De por vida","3m":"3 meses","1m":"1 mes"}},
 mx:{"title": "Pagar con Binance", "mac": "MAC del dispositivo", "plan": "Plan", "s1": "Paso 1: Escribe tu correo", "req": "(obligatorio)", "s1h": "Obligatorio. Tu recibo y la confirmación de activación se envían a este correo.", "s2": "Paso 2: Presiona el botón", "sub":"Pagas en USDT (BEP20). También sirven otras billeteras cripto.","btn": "Pagar con Binance", "howT": "Sigue los pasos en orden", "h1": "Escribe tu correo arriba (obligatorio, para tu recibo).", "h2": "Presiona el botón amarillo. Se abre una página de pago con una dirección, un código QR y el monto exacto.", "h3": "Abre Binance (o cualquier billetera cripto), luego Retirar y elige USDT.", "h4": "Red: BEP20 (BSC). Dirección: escanea el código QR o copia la dirección de la página de pago.", "h5": "Cantidad a recibir: debe ser el monto que aparece, o un poco más (+0.05 USDT).", "h6": "Confirma. Tu dispositivo se activa automáticamente en unos minutos.", "tv": "¿Estás en la tele? Escanea con tu celular el código QR de la página de pago para obtener la dirección.", "tip": "<b>Tip:</b> los exchanges como Binance descuentan una pequeña comisión por retiro, y un monto menor puede no activarse automáticamente. Binance también exige un retiro mínimo de 5 USDT.", "bad": "Ingresa un correo válido para recibir tu recibo.", "busy": "Creando el pago...", "err": "Error: ", "try_": "inténtalo de nuevo", "net": "Error de conexión. Inténtalo de nuevo.", "p": {"6m": "6 meses", "12m": "12 meses", "life": "De por vida", "3m": "3 meses", "1m": "1 mes"}},
 de:{title:"Mit Binance bezahlen",mac:"Geräte-MAC",plan:"Tarif",s1:"Schritt 1: E-Mail eingeben",req:"(Pflichtfeld)",s1h:"Pflichtfeld. Beleg und Aktivierungsbestätigung werden an diese E-Mail gesendet.",s2:"Schritt 2: Button drücken","sub":"Du zahlst in USDT (BEP20). Andere Krypto-Wallets funktionieren auch.",btn:"Mit Binance bezahlen",howT:"Bitte der Reihe nach vorgehen",
  h1:"Gib oben deine E-Mail ein (Pflicht, für deinen Beleg).",h2:"Drücke den gelben Button. Eine Zahlungsseite mit Adresse, QR-Code und dem genauen Betrag öffnet sich.",h3:"Öffne Binance (oder eine andere Krypto-Wallet), dann Auszahlen, dann USDT wählen.",h4:"Netzwerk: BEP20 (BSC). Adresse: QR-Code scannen oder die Adresse von der Zahlungsseite kopieren.",h5:"Erhaltener Betrag: genau der angezeigte Betrag oder etwas mehr (+0.05 USDT).",h6:"Bestätigen. Dein Gerät wird innerhalb weniger Minuten automatisch aktiviert.",
  tv:"Am Fernseher? Scanne den QR-Code der Zahlungsseite mit deinem Handy, um die Adresse zu erhalten.",tip:"<b>Tipp:</b> Börsen wie Binance ziehen eine kleine Auszahlungsgebühr ab, und ein geringerer Betrag wird eventuell nicht automatisch aktiviert. Binance verlangt außerdem eine Mindestauszahlung von 5 USDT.",
  bad:"Bitte gib eine gültige E-Mail für deinen Beleg ein.",busy:"Zahlung wird erstellt...",err:"Fehler: ",try_:"bitte erneut versuchen",net:"Verbindungsfehler. Bitte erneut versuchen.",
  p:{"6m":"6 Monate","12m":"12 Monate","life":"Lifetime","3m":"3 Monate","1m":"1 Monat"}},
 ar:{title:"الدفع عبر Binance",mac:"MAC الجهاز",plan:"الباقة",s1:"الخطوة 1: أدخل بريدك الإلكتروني",req:"(إلزامي)",s1h:"إلزامي. يتم إرسال الإيصال وتأكيد التفعيل إلى هذا البريد.",s2:"الخطوة 2: اضغط الزر","sub":"الدفع بعملة USDT (BEP20). المحافظ الرقمية الأخرى تعمل أيضاً.",btn:"الدفع عبر Binance",howT:"اتبع الخطوات بالترتيب",
  h1:"أدخل بريدك الإلكتروني أعلاه (إلزامي، لاستلام الإيصال).",h2:"اضغط الزر الأصفر. ستفتح صفحة دفع تحتوي على عنوان ورمز QR والمبلغ الدقيق.",h3:"افتح Binance (أو أي محفظة عملات رقمية)، ثم السحب، ثم اختر USDT.",h4:"الشبكة: BEP20 (BSC). العنوان: امسح رمز QR أو انسخ العنوان من صفحة الدفع.",h5:"المبلغ المستلَم: يجب أن يساوي المبلغ الظاهر، أو أكثر قليلاً (+0.05 USDT).",h6:"أكّد. سيتم تفعيل جهازك تلقائياً خلال دقائق.",
  tv:"على التلفاز؟ امسح رمز QR في صفحة الدفع بهاتفك للحصول على العنوان.",tip:"<b>نصيحة:</b> المنصات مثل Binance تخصم رسم سحب صغيراً، وقد لا يتم التفعيل تلقائياً إذا كان المبلغ أقل. كما تشترط Binance حداً أدنى للسحب قدره 5 USDT.",
  bad:"يرجى إدخال بريد إلكتروني صحيح لاستلام الإيصال.",busy:"جارٍ إنشاء الدفع...",err:"خطأ: ",try_:"يرجى المحاولة مرة أخرى",net:"خطأ في الاتصال. يرجى المحاولة مرة أخرى.",
  p:{"6m":"6 أشهر","12m":"12 شهراً","life":"مدى الحياة","3m":"3 أشهر","1m":"شهر واحد"}},
 it:{title:"Paga con Binance",mac:"MAC del dispositivo",plan:"Piano",s1:"Passo 1: Inserisci la tua email",req:"(obbligatorio)",s1h:"Obbligatorio. La ricevuta e la conferma di attivazione vengono inviate a questa email.",s2:"Passo 2: Premi il pulsante","sub":"Paghi in USDT (BEP20). Funzionano anche altri wallet crypto.",btn:"Paga con Binance",howT:"Segui i passaggi in ordine",
  h1:"Inserisci la tua email qui sopra (obbligatoria, per la ricevuta).",h2:"Premi il pulsante giallo. Si apre una pagina di pagamento con indirizzo, codice QR e importo esatto.",h3:"Apri Binance (o qualsiasi wallet crypto), poi Preleva, poi scegli USDT.",h4:"Rete: BEP20 (BSC). Indirizzo: scansiona il codice QR o copia l'indirizzo dalla pagina di pagamento.",h5:"Importo ricevuto: deve essere l'importo mostrato, o leggermente di più (+0.05 USDT).",h6:"Conferma. Il dispositivo viene attivato automaticamente in pochi minuti.",
  tv:"Sulla TV? Scansiona il codice QR della pagina di pagamento con il telefono per ottenere l'indirizzo.",tip:"<b>Consiglio:</b> exchange come Binance detraggono una piccola commissione di prelievo, e un importo inferiore potrebbe non attivarsi automaticamente. Binance richiede inoltre un prelievo minimo di 5 USDT.",
  bad:"Inserisci un'email valida per ricevere la ricevuta.",busy:"Creazione del pagamento...",err:"Errore: ",try_:"riprova",net:"Errore di connessione. Riprova.",
  p:{"6m":"6 mesi","12m":"12 mesi","life":"A vita","3m":"3 mesi","1m":"1 mese"}},
 fr:{title:"Payer avec Binance",mac:"MAC de l'appareil",plan:"Offre",s1:"Étape 1 : Saisissez votre e-mail",req:"(obligatoire)",s1h:"Obligatoire. Votre reçu et la confirmation d'activation sont envoyés à cet e-mail.",s2:"Étape 2 : Appuyez sur le bouton","sub":"Vous payez en USDT (BEP20). Les autres portefeuilles crypto fonctionnent aussi.",btn:"Payer avec Binance",howT:"Suivez ces étapes dans l'ordre",
  h1:"Saisissez votre e-mail ci-dessus (obligatoire, pour votre reçu).",h2:"Appuyez sur le bouton jaune. Une page de paiement s'ouvre avec une adresse, un code QR et le montant exact.",h3:"Ouvrez Binance (ou n'importe quel portefeuille crypto), puis Retirer, puis choisissez USDT.",h4:"Réseau : BEP20 (BSC). Adresse : scannez le code QR ou copiez l'adresse depuis la page de paiement.",h5:"Montant reçu : le montant affiché, ou légèrement plus (+0.05 USDT).",h6:"Confirmez. Votre appareil est activé automatiquement en quelques minutes.",
  tv:"Sur une TV ? Scannez le code QR de la page de paiement avec votre téléphone pour obtenir l'adresse.",tip:"<b>Conseil :</b> les plateformes comme Binance prélèvent de petits frais de retrait, et un montant inférieur peut ne pas s'activer automatiquement. Binance exige aussi un retrait minimum de 5 USDT.",
  bad:"Veuillez saisir un e-mail valide pour recevoir votre reçu.",busy:"Création du paiement...",err:"Erreur : ",try_:"veuillez réessayer",net:"Erreur de connexion. Veuillez réessayer.",
  p:{"6m":"6 mois","12m":"12 mois","life":"À vie","3m":"3 mois","1m":"1 mois"}},
 ro:{title:"Plătește cu Binance",mac:"MAC dispozitiv",plan:"Plan",s1:"Pasul 1: Introdu emailul tău",req:"(obligatoriu)",s1h:"Obligatoriu. Chitanța și confirmarea activării sunt trimise la acest email.",s2:"Pasul 2: Apasă butonul","sub":"Plătești în USDT (BEP20). Funcționează și alte portofele crypto.",btn:"Plătește cu Binance",howT:"Urmează pașii în ordine",
  h1:"Introdu emailul mai sus (obligatoriu, pentru chitanță).",h2:"Apasă butonul galben. Se deschide o pagină de plată cu o adresă, un cod QR și suma exactă.",h3:"Deschide Binance (sau orice portofel crypto), apoi Withdraw, apoi alege USDT.",h4:"Rețea: BEP20 (BSC). Adresă: scanează codul QR sau copiază adresa din pagina de plată.",h5:"Suma primită: suma afișată, sau puțin mai mult (+0.05 USDT).",h6:"Confirmă. Dispozitivul tău este activat automat în câteva minute.",
  tv:"Pe un TV? Scanează codul QR din pagina de plată cu telefonul pentru a obține adresa.",tip:"<b>Sfat:</b> bursele precum Binance rețin o mică taxă de retragere, iar o sumă mai mică poate să nu se activeze automat. Binance cere și o retragere minimă de 5 USDT.",
  bad:"Introdu un email valid pentru a primi chitanța.",busy:"Se creează plata...",err:"Eroare: ",try_:"încearcă din nou",net:"Eroare de conexiune. Încearcă din nou.",
  p:{"6m":"6 luni","12m":"12 luni","life":"Pe viață","3m":"3 luni","1m":"1 lună"}},
 pt:{title:"Pagar com Binance",mac:"MAC do dispositivo",plan:"Plano",s1:"Passo 1: Digite o seu email",req:"(obrigatório)",s1h:"Obrigatório. O recibo e a confirmação de ativação são enviados para este email.",s2:"Passo 2: Pressione o botão","sub":"Paga em USDT (BEP20). Outras carteiras cripto também funcionam.",btn:"Pagar com Binance",howT:"Siga os passos por ordem",
  h1:"Digite o seu email acima (obrigatório, para o recibo).",h2:"Pressione o botão amarelo. Abre-se uma página de pagamento com um endereço, um código QR e o valor exato.",h3:"Abra a Binance (ou qualquer carteira cripto), depois Sacar, depois escolha USDT.",h4:"Rede: BEP20 (BSC). Endereço: leia o código QR ou copie o endereço da página de pagamento.",h5:"Valor a receber: o valor mostrado, ou um pouco mais (+0.05 USDT).",h6:"Confirme. O seu dispositivo é ativado automaticamente em poucos minutos.",
  tv:"Na TV? Leia o código QR da página de pagamento com o telemóvel para obter o endereço.",tip:"<b>Dica:</b> corretoras como a Binance descontam uma pequena taxa de saque, e um valor menor pode não ativar automaticamente. A Binance também exige um saque mínimo de 5 USDT.",
  bad:"Digite um email válido para receber o recibo.",busy:"A criar o pagamento...",err:"Erro: ",try_:"tente novamente",net:"Erro de ligação. Tente novamente.",
  p:{"6m":"6 meses","12m":"12 meses","life":"Vitalício","3m":"3 meses","1m":"1 mês"}},
 tr:{title:"Binance ile öde",mac:"Cihaz MAC",plan:"Paket",s1:"Adım 1: E-postanızı yazın",req:"(zorunlu)",s1h:"Zorunlu. Makbuzunuz ve aktivasyon onayı bu e-postaya gönderilir.",s2:"Adım 2: Düğmeye basın","sub":"Ödeme USDT (BEP20) ile yapılır. Diğer kripto cüzdanlar da olur.",btn:"Binance ile öde",howT:"Adımları sırayla izleyin",h1:"Yukarıya e-postanızı yazın (zorunlu, makbuz için).",h2:"Sarı düğmeye basın. Adres, QR kod ve tam tutarın olduğu bir ödeme sayfası açılır.",h3:"Binance'i (veya herhangi bir kripto cüzdanı) açın, Çekim'e girin ve USDT'yi seçin.",h4:"Ağ: BEP20 (BSC). Adres: QR kodu tarayın veya adresi ödeme sayfasından kopyalayın.",h5:"Alınacak tutar: gösterilen tutar veya biraz fazlası (+0.05 USDT).",h6:"Onaylayın. Cihazınız birkaç dakika içinde otomatik olarak etkinleşir.",tv:"TV'de misiniz? Adresi almak için ödeme sayfasındaki QR kodu telefonunuzla tarayın.",tip:"<b>İpucu:</b> Binance gibi borsalar küçük bir çekim ücreti keser ve daha düşük bir tutar otomatik etkinleşmeyebilir. Binance ayrıca en az 5 USDT çekim şartı koyar.",bad:"Makbuzu almak için geçerli bir e-posta girin.",busy:"Ödeme oluşturuluyor...",err:"Hata: ",try_:"lütfen tekrar deneyin",net:"Bağlantı hatası. Lütfen tekrar deneyin.",p:{"6m": "6 Ay", "12m": "12 Ay", "life": "Ömür boyu", "3m": "3 Ay", "1m": "1 Ay"}},
 nl:{title:"Betaal met Binance",mac:"MAC van apparaat",plan:"Abonnement",s1:"Stap 1: Vul je e-mail in",req:"(verplicht)",s1h:"Verplicht. Je bon en activatiebevestiging worden naar dit e-mailadres gestuurd.",s2:"Stap 2: Druk op de knop","sub":"Je betaalt in USDT (BEP20). Andere crypto-wallets werken ook.",btn:"Betaal met Binance",howT:"Volg deze stappen in volgorde",h1:"Vul hierboven je e-mail in (verplicht, voor je bon).",h2:"Druk op de gele knop. Er opent een betaalpagina met een adres, een QR-code en het exacte bedrag.",h3:"Open Binance (of een andere crypto-wallet), kies Opnemen en dan USDT.",h4:"Netwerk: BEP20 (BSC). Adres: scan de QR-code of kopieer het adres van de betaalpagina.",h5:"Te ontvangen bedrag: het getoonde bedrag, of iets meer (+0.05 USDT).",h6:"Bevestig. Je apparaat wordt binnen enkele minuten automatisch geactiveerd.",tv:"Op een tv? Scan de QR-code op de betaalpagina met je telefoon om het adres te krijgen.",tip:"<b>Tip:</b> beurzen zoals Binance houden een kleine opnamekost in, en een lager bedrag activeert mogelijk niet automatisch. Binance vereist ook een minimale opname van 5 USDT.",bad:"Vul een geldig e-mailadres in om je bon te ontvangen.",busy:"Betaling wordt aangemaakt...",err:"Fout: ",try_:"probeer het opnieuw",net:"Verbindingsfout. Probeer het opnieuw.",p:{"6m": "6 maanden", "12m": "12 maanden", "life": "Levenslang", "3m": "3 maanden", "1m": "1 maand"}},
 pl:{title:"Zapłać przez Binance",mac:"MAC urządzenia",plan:"Plan",s1:"Krok 1: Wpisz swój e-mail",req:"(wymagane)",s1h:"Wymagane. Potwierdzenie płatności i aktywacji zostanie wysłane na ten adres.",s2:"Krok 2: Naciśnij przycisk","sub":"Płacisz w USDT (BEP20). Inne portfele krypto też działają.",btn:"Zapłać przez Binance",howT:"Wykonaj kroki po kolei",h1:"Wpisz powyżej swój e-mail (wymagane, do potwierdzenia).",h2:"Naciśnij żółty przycisk. Otworzy się strona płatności z adresem, kodem QR i dokładną kwotą.",h3:"Otwórz Binance (lub inny portfel krypto), wybierz Wypłać, a następnie USDT.",h4:"Sieć: BEP20 (BSC). Adres: zeskanuj kod QR lub skopiuj adres ze strony płatności.",h5:"Kwota otrzymywana: wyświetlona kwota lub nieco więcej (+0.05 USDT).",h6:"Potwierdź. Urządzenie zostanie aktywowane automatycznie w ciągu kilku minut.",tv:"Na telewizorze? Zeskanuj telefonem kod QR na stronie płatności, aby uzyskać adres.",tip:"<b>Wskazówka:</b> giełdy takie jak Binance pobierają niewielką opłatę za wypłatę, a mniejsza kwota może nie aktywować się automatycznie. Binance wymaga też minimalnej wypłaty 5 USDT.",bad:"Podaj prawidłowy adres e-mail, aby otrzymać potwierdzenie.",busy:"Tworzenie płatności...",err:"Błąd: ",try_:"spróbuj ponownie",net:"Błąd połączenia. Spróbuj ponownie.",p:{"6m": "6 miesięcy", "12m": "12 miesięcy", "life": "Dożywotnio", "3m": "3 miesiące", "1m": "1 miesiąc"}},
 ru:{title:"Оплата через Binance",mac:"MAC устройства",plan:"Тариф",s1:"Шаг 1: Введите свой email",req:"(обязательно)",s1h:"Обязательно. Чек и подтверждение активации придут на этот адрес.",s2:"Шаг 2: Нажмите кнопку","sub":"Оплата в USDT (BEP20). Другие криптокошельки тоже подходят.",btn:"Оплата через Binance",howT:"Выполняйте шаги по порядку",h1:"Введите выше свой email (обязательно, для чека).",h2:"Нажмите жёлтую кнопку. Откроется страница оплаты с адресом, QR-кодом и точной суммой.",h3:"Откройте Binance (или другой крипто-кошелёк), выберите Вывод, затем USDT.",h4:"Сеть: BEP20 (BSC). Адрес: отсканируйте QR-код или скопируйте адрес со страницы оплаты.",h5:"Сумма к получению: указанная сумма или чуть больше (+0.05 USDT).",h6:"Подтвердите. Устройство активируется автоматически в течение нескольких минут.",tv:"Смотрите на ТВ? Отсканируйте QR-код на странице оплаты телефоном, чтобы получить адрес.",tip:"<b>Совет:</b> биржи вроде Binance удерживают небольшую комиссию за вывод, и меньшая сумма может не активироваться автоматически. Binance также требует минимальный вывод 5 USDT.",bad:"Введите действительный email, чтобы получить чек.",busy:"Создание платежа...",err:"Ошибка: ",try_:"попробуйте снова",net:"Ошибка соединения. Попробуйте снова.",p:{"6m": "6 месяцев", "12m": "12 месяцев", "life": "Навсегда", "3m": "3 месяца", "1m": "1 месяц"}},
 el:{title:"Πληρωμή με Binance",mac:"MAC συσκευής",plan:"Πλάνο",s1:"Βήμα 1: Γράψτε το email σας",req:"(υποχρεωτικό)",s1h:"Υποχρεωτικό. Η απόδειξη και η επιβεβαίωση ενεργοποίησης στέλνονται σε αυτό το email.",s2:"Βήμα 2: Πατήστε το κουμπί","sub":"Πληρώνετε σε USDT (BEP20). Λειτουργούν και άλλα πορτοφόλια κρυπτο.",btn:"Πληρωμή με Binance",howT:"Ακολουθήστε τα βήματα με τη σειρά",h1:"Γράψτε παραπάνω το email σας (υποχρεωτικό, για την απόδειξη).",h2:"Πατήστε το κίτρινο κουμπί. Ανοίγει σελίδα πληρωμής με διεύθυνση, κωδικό QR και το ακριβές ποσό.",h3:"Ανοίξτε το Binance (ή άλλο πορτοφόλι κρυπτονομισμάτων), επιλέξτε Ανάληψη και μετά USDT.",h4:"Δίκτυο: BEP20 (BSC). Διεύθυνση: σαρώστε τον κωδικό QR ή αντιγράψτε τη διεύθυνση από τη σελίδα πληρωμής.",h5:"Ποσό λήψης: το ποσό που εμφανίζεται ή λίγο περισσότερο (+0.05 USDT).",h6:"Επιβεβαιώστε. Η συσκευή ενεργοποιείται αυτόματα σε λίγα λεπτά.",tv:"Στην τηλεόραση; Σαρώστε με το κινητό τον κωδικό QR στη σελίδα πληρωμής για να πάρετε τη διεύθυνση.",tip:"<b>Συμβουλή:</b> χρηματιστήρια όπως το Binance παρακρατούν μικρή χρέωση ανάληψης και ένα μικρότερο ποσό μπορεί να μην ενεργοποιηθεί αυτόματα. Το Binance απαιτεί επίσης ελάχιστη ανάληψη 5 USDT.",bad:"Εισάγετε έγκυρο email για να λάβετε την απόδειξη.",busy:"Δημιουργία πληρωμής...",err:"Σφάλμα: ",try_:"δοκιμάστε ξανά",net:"Σφάλμα σύνδεσης. Δοκιμάστε ξανά.",p:{"6m": "6 μήνες", "12m": "12 μήνες", "life": "Εφ' όρου ζωής", "3m": "3 μήνες", "1m": "1 μήνας"}},
 sv:{title:"Betala med Binance",mac:"Enhetens MAC",plan:"Plan",s1:"Steg 1: Ange din e-post",req:"(obligatoriskt)",s1h:"Obligatoriskt. Ditt kvitto och aktiveringsbekräftelsen skickas till den här e-posten.",s2:"Steg 2: Tryck på knappen","sub":"Du betalar i USDT (BEP20). Andra kryptoplånböcker fungerar också.",btn:"Betala med Binance",howT:"Följ stegen i ordning",h1:"Ange din e-post ovan (obligatoriskt, för kvittot).",h2:"Tryck på den gula knappen. En betalsida öppnas med en adress, en QR-kod och exakt belopp.",h3:"Öppna Binance (eller valfri kryptoplånbok), välj Ta ut och sedan USDT.",h4:"Nätverk: BEP20 (BSC). Adress: skanna QR-koden eller kopiera adressen från betalsidan.",h5:"Mottaget belopp: visat belopp, eller lite mer (+0.05 USDT).",h6:"Bekräfta. Din enhet aktiveras automatiskt inom några minuter.",tv:"På en TV? Skanna QR-koden på betalsidan med mobilen för att få adressen.",tip:"<b>Tips:</b> börser som Binance drar en liten uttagsavgift, och ett lägre belopp kanske inte aktiveras automatiskt. Binance kräver också minst 5 USDT i uttag.",bad:"Ange en giltig e-postadress för att få kvittot.",busy:"Skapar betalning...",err:"Fel: ",try_:"försök igen",net:"Anslutningsfel. Försök igen.",p:{"6m": "6 månader", "12m": "12 månader", "life": "Livstid", "3m": "3 månader", "1m": "1 månad"}}
};
var T_TG = {
 en:["or","Pay with PayPal via Telegram","Chat with us on Telegram. We'll send you the PayPal link and activate your device."],
 sq:["ose","Paguaj me PayPal përmes Telegram","Na shkruaj në Telegram. Të dërgojmë linkun e PayPal dhe ta aktivizojmë pajisjen."],
 es:["o","Pagar con PayPal por Telegram","Escríbenos por Telegram. Te enviamos el enlace de PayPal y activamos tu dispositivo."],
 mx:["o","Pagar con PayPal por Telegram","Escríbenos por Telegram. Te mandamos el link de PayPal y activamos tu dispositivo."],
 de:["oder","Mit PayPal über Telegram bezahlen","Schreib uns auf Telegram. Wir senden dir den PayPal-Link und aktivieren dein Gerät."],
 ar:["أو","ادفع عبر PayPal من خلال Telegram","راسلنا على Telegram. سنرسل لك رابط PayPal ونفعّل جهازك."],
 it:["oppure","Paga con PayPal tramite Telegram","Scrivici su Telegram. Ti inviamo il link PayPal e attiviamo il tuo dispositivo."],
 fr:["ou","Payer par PayPal via Telegram","Écrivez-nous sur Telegram. Nous vous envoyons le lien PayPal et activons votre appareil."],
 ro:["sau","Plătește cu PayPal prin Telegram","Scrie-ne pe Telegram. Îți trimitem linkul PayPal și îți activăm dispozitivul."],
 pt:["ou","Pagar com PayPal pelo Telegram","Fale connosco no Telegram. Enviamos o link do PayPal e ativamos o seu dispositivo."],
 tr:["veya","Telegram üzerinden PayPal ile öde","Bize Telegram'dan yazın. PayPal bağlantısını gönderir ve cihazınızı etkinleştiririz."],
 nl:["of","Betaal met PayPal via Telegram","Stuur ons een bericht op Telegram. We sturen je de PayPal-link en activeren je apparaat."],
 pl:["lub","Zapłać PayPal przez Telegram","Napisz do nas na Telegramie. Wyślemy link PayPal i aktywujemy urządzenie."],
 ru:["или","Оплатить PayPal через Telegram","Напишите нам в Telegram. Мы пришлём ссылку PayPal и активируем устройство."],
 el:["ή","Πληρωμή με PayPal μέσω Telegram","Στείλτε μας μήνυμα στο Telegram. Θα σας στείλουμε το link του PayPal και θα ενεργοποιήσουμε τη συσκευή σας."],
 sv:["eller","Betala med PayPal via Telegram","Skriv till oss på Telegram. Vi skickar PayPal-länken och aktiverar din enhet."]
};
for (var _l in T_TG) { if (T[_l]) { T[_l].orTxt = T_TG[_l][0]; T[_l].tgBtn = T_TG[_l][1]; T[_l].tgHint = T_TG[_l][2]; } }
var T_PP = {"en": ["Activate your device", "Step 2: Choose how to pay", "Pay with PayPal or card", "Secure payment by PayPal. Activation is automatic.", "Paying with Binance", "Need help? Chat with us on Telegram"], "sq": ["Aktivizo pajisjen", "Hapi 2: Zgjidh si të paguash", "Paguaj me PayPal ose kartë", "Pagesë e sigurt me PayPal. Aktivizimi është automatik.", "Pagesa me Binance", "Ndihmë? Shkruaj në Telegram"], "es": ["Activa tu dispositivo", "Paso 2: Elige cómo pagar", "Pagar con PayPal o tarjeta", "Pago seguro con PayPal. La activación es automática.", "Pagar con Binance", "¿Ayuda? Escríbenos por Telegram"], "de": ["Gerät aktivieren", "Schritt 2: Zahlungsart wählen", "Mit PayPal oder Karte bezahlen", "Sichere Zahlung über PayPal. Die Aktivierung erfolgt automatisch.", "Bezahlen mit Binance", "Hilfe? Schreibe uns auf Telegram"], "ar": ["تفعيل جهازك", "الخطوة 2: اختر طريقة الدفع", "الدفع عبر PayPal أو البطاقة", "دفع آمن عبر PayPal. التفعيل تلقائي.", "الدفع عبر Binance", "تحتاج مساعدة؟ راسلنا على Telegram"], "it": ["Attiva il tuo dispositivo", "Passo 2: Scegli come pagare", "Paga con PayPal o carta", "Pagamento sicuro con PayPal. L'attivazione è automatica.", "Pagare con Binance", "Serve aiuto? Scrivici su Telegram"], "fr": ["Activez votre appareil", "Étape 2 : Choisissez comment payer", "Payer avec PayPal ou par carte", "Paiement sécurisé par PayPal. L'activation est automatique.", "Payer avec Binance", "Besoin d'aide ? Écrivez-nous sur Telegram"], "ro": ["Activează dispozitivul", "Pasul 2: Alege cum plătești", "Plătește cu PayPal sau card", "Plată sigură prin PayPal. Activarea este automată.", "Plata cu Binance", "Ai nevoie de ajutor? Scrie-ne pe Telegram"], "pt": ["Ative o seu dispositivo", "Passo 2: Escolha como pagar", "Pagar com PayPal ou cartão", "Pagamento seguro pelo PayPal. A ativação é automática.", "Pagar com Binance", "Precisa de ajuda? Fale connosco no Telegram"], "tr": ["Cihazınızı etkinleştirin", "Adım 2: Ödeme yöntemini seçin", "PayPal veya kartla öde", "PayPal ile güvenli ödeme. Aktivasyon otomatiktir.", "Binance ile ödeme", "Yardım mı lazım? Telegram'dan yazın"], "nl": ["Activeer je apparaat", "Stap 2: Kies hoe je betaalt", "Betaal met PayPal of kaart", "Veilig betalen via PayPal. Activering gebeurt automatisch.", "Betalen met Binance", "Hulp nodig? Stuur ons een bericht op Telegram"], "pl": ["Aktywuj urządzenie", "Krok 2: Wybierz sposób płatności", "Zapłać przez PayPal lub kartą", "Bezpieczna płatność przez PayPal. Aktywacja jest automatyczna.", "Płatność przez Binance", "Potrzebujesz pomocy? Napisz do nas na Telegramie"], "ru": ["Активируйте устройство", "Шаг 2: Выберите способ оплаты", "Оплатить через PayPal или картой", "Безопасная оплата через PayPal. Активация автоматическая.", "Оплата через Binance", "Нужна помощь? Напишите нам в Telegram"], "el": ["Ενεργοποιήστε τη συσκευή", "Βήμα 2: Επιλέξτε τρόπο πληρωμής", "Πληρωμή με PayPal ή κάρτα", "Ασφαλής πληρωμή μέσω PayPal. Η ενεργοποίηση είναι αυτόματη.", "Πληρωμή με Binance", "Χρειάζεστε βοήθεια; Γράψτε μας στο Telegram"], "sv": ["Aktivera din enhet", "Steg 2: Välj hur du betalar", "Betala med PayPal eller kort", "Säker betalning via PayPal. Aktiveringen sker automatiskt.", "Betala med Binance", "Behöver du hjälp? Skriv till oss på Telegram"], "mx": ["Activa tu dispositivo", "Paso 2: Elige cómo pagar", "Pagar con PayPal o tarjeta", "Pago seguro con PayPal. La activación es automática.", "Pagar con Binance", "¿Ayuda? Escríbenos por Telegram"]};
for (var _k in T_PP) { if (T[_k]) { var _a = T_PP[_k]; T[_k].title=_a[0]; T[_k].howT=_a[4]; T[_k].tgBtn=_a[5]; T[_k].tgHint=""; } }
(function(){
  var EUR = {"3m":"3.99","6m":"5.99","12m":"8.99","life":"14.99"};
  var name = (T.en.p[PLAN] || PLAN);
  var txt = "Hi! I need help with the " + name + " plan. My MAC: " + MAC;
  var a = document.getElementById("tgBtn");
  if (a) a.href = "https://t.me/vision4k_support?text=" + encodeURIComponent(txt);
})();
var cur = "en";
function setLang(l){
  if(!T[l]) l = "en"; cur = l;
  try{ localStorage.setItem("v4k_pay_lang", l); }catch(e){}
  var d = T[l], nodes = document.querySelectorAll("[data-i]");
  for (var i=0;i<nodes.length;i++){ var k = nodes[i].getAttribute("data-i"); if (d[k]!=null) nodes[i].innerHTML = d[k]; }
  document.getElementById("planName").textContent = d.p[PLAN] || PLAN;
  document.documentElement.lang = (l === "mx" ? "es-MX" : l);
  var rtl = (l === "ar"); document.getElementById("box").setAttribute("dir", rtl ? "rtl" : "ltr");
  document.getElementById("lang").value = l;
}
(function(){
  var manual = ""; try{ manual = localStorage.getItem("v4k_pay_manual") || ""; }catch(e){}
  var saved = ""; try{ saved = localStorage.getItem("v4k_pay_lang") || ""; }catch(e){}
  var isManual = !!(manual && T[saved]);
  setLang(isManual ? saved : (T[LANG_Q] ? LANG_Q : (T[saved] ? saved : "en")));
  document.getElementById("lang").addEventListener("change", function(){
    isManual = true;
    try{ localStorage.setItem("v4k_pay_manual", "1"); }catch(e){}
    setLang(this.value);
  });
  /* Auto language by visitor country (IP), unless the visitor chose a language manually */
  var MAP = {
    AL:"sq",XK:"sq",RO:"ro",MD:"ro",DE:"de",AT:"de",CH:"de",LI:"de",IT:"it",SM:"it",VA:"it",
    FR:"fr",BE:"fr",LU:"fr",MC:"fr",DZ:"fr",TN:"fr",MA:"fr",SN:"fr",CI:"fr",CM:"fr",HT:"fr",
    PT:"pt",BR:"pt",AO:"pt",MZ:"pt",
    TR:"tr",NL:"nl",PL:"pl",RU:"ru",BY:"ru",KZ:"ru",GR:"el",CY:"el",SE:"sv",
    ES:"es",AR:"es",MX:"mx",CO:"mx",CL:"mx",PE:"mx",VE:"mx",UY:"mx",PY:"mx",BO:"mx",EC:"mx",CR:"mx",PA:"mx",GT:"mx",DO:"mx",HN:"mx",SV:"mx",NI:"mx",CU:"mx",PR:"mx",
    SA:"ar",AE:"ar",EG:"ar",IQ:"ar",JO:"ar",KW:"ar",QA:"ar",BH:"ar",OM:"ar",LB:"ar",LY:"ar",SY:"ar",YE:"ar",SD:"ar",PS:"ar"
  };
  function use(cc){
    if (isManual || !cc) return;
    try{ localStorage.setItem("v4k_cc", String(cc).toUpperCase()); }catch(e){}
    var l = MAP[String(cc).toUpperCase()] || "en";
    if (l !== cur) setLang(l);
  }
  if (isManual) return;
  var cached = ""; try{ cached = localStorage.getItem("v4k_cc") || ""; }catch(e){}
  if (cached) { use(cached); return; }
  function get(url, cb){
    var done = false, ctl = window.AbortController ? new AbortController() : null;
    var tm = setTimeout(function(){ if(!done){ done = true; if(ctl) ctl.abort(); cb(""); } }, 3500);
    fetch(url, ctl ? {signal: ctl.signal} : {}).then(function(r){ return r.text(); }).then(function(t){
      if(done) return; done = true; clearTimeout(tm); cb(t);
    }).catch(function(){ if(!done){ done = true; clearTimeout(tm); cb(""); } });
  }
  get("https://api.country.is/", function(t){
    var m = /"country"\s*:\s*"([A-Za-z]{2})"/.exec(t || "");
    if (m) { use(m[1]); return; }
    get("https://www.cloudflare.com/cdn-cgi/trace", function(t2){
      var m2 = /loc=([A-Za-z]{2})/.exec(t2 || "");
      if (m2) use(m2[1]);
    });
  });
})();
function pay(coin){
  var d = T[cur], em = document.getElementById('em').value.trim(), msg = document.getElementById('msg');
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(em)) {
    msg.textContent = d.bad;
    document.getElementById('em').focus();
    return;
  }
  msg.textContent = d.busy;
  fetch('create_payment.php?mac=' + encodeURIComponent(MAC) + '&plan=' + encodeURIComponent(PLAN) + '&coin=' + coin + '&email=' + encodeURIComponent(em))
    .then(function(r){ return r.json(); })
    .then(function(x){
      if (x.success) { window.location.href = x.invoice_url; }
      else { msg.textContent = d.err + (x.error || d.try_); }
    })
    .catch(function(){ msg.textContent = d.net; });
}
</script>
</body>
</html>
