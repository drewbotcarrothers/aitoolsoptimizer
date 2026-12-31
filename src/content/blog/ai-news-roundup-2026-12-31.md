---
title: "AI News Roundup – December 31, 2026"
description: "Today’s AI news: Elon Musk renames xAI’s new model Grok 5 and opens a beta to select users; the NYT reports SpaceX trained Grok on Claude outputs; US agencies name the encryption to retire first; Alibaba launches Qwen-Image-3.5 and Qwen-Audio-4; Dario Amodei puts security first; Xiaomi unveils its XR-2 robot model; GPT and Gemini models drive real cars, slowly."
pubDate: 2026-12-31T15:30:00-05:00
tags: ["ai-news"]
relatedTools: ["grok", "claude", "chatgpt", "gemini", "elevenlabs"]
sample: false
draft: false
---

## TL;DR

- **Elon Musk says xAI’s new model is now called Grok 5** and that it is “exceeding all publicly released frontier models on some real-world Tesla/SpaceX engineering benchmarks.” A beta is open to “a select number of users,” with no public release date.
- **The New York Times reports that SpaceX engineers covertly used Anthropic’s Claude to train Grok.** Musk calls the amount “microscopic” and says he, not Anthropic, cut off access.
- **US agencies named the encryption to retire first** because of AI-driven math discoveries: DSA, deprecated Diffie-Hellman groups, pairing-based cryptography and most prime-field elliptic curves.
- **Alibaba released Qwen-Image-3.5**, which it says stays consistent through 100+ rounds of edits, at $0.012 per 1K image.
- **Alibaba also released three Qwen-Audio-4 voice models.** The text-to-speech model ranks first in English on both of Artificial Analysis’s Speech Arena leaderboards.
- **Anthropic CEO Dario Amodei says security is Anthropic’s top priority for 2027**, “even if it slows down model development.”
- **Xiaomi unveiled Xiaomi-Robotics-2 (XR-2)**, a robot model it says handles 200+ tasks without fine-tuning. The weights aren’t out yet.
- **General-purpose AI models from OpenAI and Google drove real cars** around cone courses in a parking lot, but far more slowly than a person.

**Today’s take:** Grok 5 is the headline, but the claims around it come in three very different flavors: Musk’s own engineering tests, an internal xAI score, and projected charts spreading on X. Knowing which is which matters more than any single number.

---

<div class="video-embed" style="position:relative;width:100%;max-width:960px;aspect-ratio:16/9;margin:1.5rem 0;border-radius:12px;overflow:hidden;background:#000;">
  <iframe src="https://www.youtube-nocookie.com/embed/5oamh7TjBDk" title="Grok 5 changes the race..." style="position:absolute;inset:0;width:100%;height:100%;border:0;" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
</div>

## Is Grok 5 really catching up to the frontier labs?

**Short answer:** Musk says it is on some of his companies’ own engineering tests, but there’s no independent score for Grok 5 yet. On the evening of **Dec 30** (US time), Musk wrote on X: “The new Grok model is now exceeding all publicly released frontier models on some real-world Tesla/SpaceX engineering benchmarks and keeps getting better. Makes sense to call it Grok 5. We have opened up usage of Grok 5 beta to a select number of users for feedback on what rough edges still need to be addressed.”

Read closely, the claim is narrow. It covers “some” benchmarks, they are Tesla and SpaceX’s internal engineering tests, and Musk didn’t publish scores or name the rival models. He also gave no date for a wider release. The newest Grok most people can use is still **Grok 4.7**, released in September.

Here’s how the numbers around Grok 5 compare:

| Score | What it is | Source |
|---|---|---|
| Claude Opus 5.6: **65** | Live Artificial Analysis Intelligence Index, Dec 31 | Artificial Analysis |
| Claude Fable 5.2: **62** | Live index, Dec 31 | Artificial Analysis |
| GPT-6.3 Astra: **61** | Live index, Dec 31 | Artificial Analysis |
| Gemini 4 Neon: **59** | Live index, Dec 31 | Artificial Analysis |
| Grok 4.7: **34** | Live index, Dec 31; best Grok listed | Artificial Analysis |
| 1.8T Grok model: **56.8** | Internal xAI evaluation on the Artificial Analysis index, shared Dec 27 | Musk on X, as reported |
| Grok 5: **about 66** | **Projected** charts circulating on X; not an official score | Posts on X |

The 56.8 result came from an internal xAI chart Musk shared on Dec 27, when the model was still being called the Grok 4.8 candidate. It put the 1.8-trillion-parameter model sixth. The charts putting Grok 5 at about 66, just above Opus 5.6, are labeled “projected” in their own fine print, and Grok’s account on X has said they are not measured public results. Artificial Analysis hasn’t listed Grok 5.

Behind all of this, Musk said on **Dec 24** that a larger **3.6T looped model** had started training. He has described it as “too big to serve efficiently” but useful as a teacher for other models.

**Why it matters to you:** If you use [Grok](/tools/grok/), nothing changes today: Grok 5 is a closed beta with no sign-up page. Treat any offer of Grok 5 access from an email, DM or unfamiliar site with suspicion. When comparing models, check whether a score is independent, internal or projected before you switch tools. Our [AI model comparison](/models/) lists the models you can actually use now.

**Sources:** [Elon Musk on X (Grok 5 beta)](https://x.com/elonmusk/status/2138440381725319215) · [Artificial Analysis leaderboard](https://artificialanalysis.ai/leaderboards/models) · [Musk on X (3.6T model starts training, Dec 24)](https://x.com/elonmusk/status/2136222634945790377) · [Projected chart on X (@0xZetas)](https://x.com/0xZetas/status/2138658229395620323) · [Grok on X: projected numbers are not measured results](https://x.com/grok/status/2138703118695112824) · [TeslaNorth](https://teslanorth.com/2026/12/30/grok-5-beta-select-users-musk/)

---

## Did SpaceX train Grok on Claude’s answers?

**Short answer:** The New York Times says yes, citing current and former employees; Musk disputes how much it mattered. On **Dec 30**, the Times reported that SpaceX engineers “covertly used Anthropic’s AI to train its Grok chatbot,” according to two of six current and former employees it interviewed. Training one AI model on another’s answers is called **distillation**, and Anthropic’s terms of service prohibit it.

According to the report, teams inside SpaceX compared Grok’s answers with Anthropic’s models for over a year, and at times uploaded Anthropic’s answers directly into Grok. A later project aimed to collect 1 million step-by-step examples of Anthropic’s AI completing coding tasks, but stopped after 100,000. The Times says that when Anthropic’s senior leaders learned the extent of the work, they complained to SpaceX, and access for SpaceX and Tesla engineers was disabled in November. It adds that for more than a year SpaceX found new workarounds each time Anthropic cut it off.

Musk responded on X: “Regarding Grok, we train with ~130 trillion tokens. Some microscopic number of Anthropic coding examples is irrelevant.” He said he was “the one who briefly cut Anthropic usage off at SpaceX and Tesla recently over a dispute regarding what I would call ‘tainted data’,” that access was restored within a few days, and that Tesla signed a long-term usage agreement with Anthropic last week. SpaceX and Tesla didn’t respond to the Times, and Anthropic declined to comment.

**Why it matters to you:** Distillation disputes are pushing AI companies to police how their outputs are used, and that can affect which models show up inside the tools you use. If a product you rely on routes tasks to another company’s model, expect those arrangements to change.

**Sources:** [New York Times via Honolulu Star-Advertiser](https://www.staradvertiser.com/2026/12/30/breaking-news/spacex-used-anthropics-ai-to-train-grok-sources-say/) · [Elon Musk on X (response to the NYT)](https://x.com/elonmusk/status/2138338069463912780) · [Reuters](https://www.reuters.com/business/media-telecom/spacex-covertly-used-anthropic-ai-train-grok-new-york-times-reports-2026-12-30/)

---

## Which encryption does the US say to retire first?

**Short answer:** DSA, deprecated Diffie-Hellman groups and pairing-based cryptography, immediately, followed quickly by most common elliptic-curve cryptography. On **Dec 30**, the NSA, CISA, NIST, the Office of the Director of National Intelligence and the Office of the National Cyber Director published a follow-up to their Dec 2 joint statement on post-quantum cryptography. They said their assessment “has not changed” and that the call for faster migration “should be treated with an increased sense of urgency,” citing “mathematical discoveries by US frontier SI labs” that pose a risk to some traditional public key cryptography.

| Prioritize for migration | Urgency |
|---|---|
| DSA (Digital Signature Algorithm) | Most vulnerable; mitigate immediately |
| Deprecated Diffie-Hellman groups (such as IKE groups 22, 23 and 24) | Most vulnerable; mitigate immediately |
| Elliptic curve pairing-based cryptography | Most vulnerable; mitigate immediately |
| Prime-field elliptic curves other than P-384 or P-521 (such as ECDH P-256, ECDSA P-256, Ed25519) | Transition quickly |

The agencies say high-value assets should come first, and that priorities should also weigh long-term data confidentiality, keys used for trust and authentication, exposure to attack (internet-facing versus internal) and how long a transition takes. Where needed as an interim step, they suggest moving to algorithms that remain approved in NIST’s revised guidelines. The statement is aimed at organizations securing sensitive information, not at individual consumers.

**Why it matters to you:** If you run websites, VPNs, signing systems or cloud services, this is a concrete list to hand to whoever manages your cryptography. For everyone else, the practical step is the same as always: keep devices, browsers and apps updated.

**Sources:** [NIST: USG Follow-Up Joint Statement on Post Quantum Cryptography](https://www.nist.gov/news-events/news/2026/12/usg-follow-joint-statement-post-quantum-cryptography)

---

## What is Qwen-Image-3.5, and how much does it cost?

**Short answer:** A hosted Alibaba image model built for long chains of edits, at $0.012 per 1K output image. On **Dec 30**, Alibaba’s Qwen team released Qwen-Image-3.5 for text-to-image, image-to-image and multi-turn editing. Alibaba says “pixel-level consistency holds even after a hundred rounds of changes,” and it showed demo chains of up to 500 edits on one Mona Lisa image. That consistency claim is Alibaba’s own.

Other features: up to **10 reference images** in one request, direct output of transparent (RGBA) images, and text rendering in dozens of languages. On Arena’s blind-vote image editing board, it scored **1,481** on single-image edits. Alibaba says that makes it the #2 lab overall.

| Qwen-Image-3.5 price | USD |
|---|---|
| Input image (1K or 2K) | $0.008 |
| 1K output image | $0.012 |
| 2K output image | $0.024 |

It runs only on Alibaba’s cloud, through QwenCloud and Model Studio; no weights were released. Developers should note that the API keeps no edit history, so each result has to be saved and sent back as the next reference, and result URLs expire after 24 hours.

**Why it matters to you:** If you edit product photos, ads or brand images in many small steps, a model that keeps earlier details intact can save rework, and the per-image price is low. Budget for input images too, since resubmitted results are billed.

**Sources:** [Alibaba Qwen on X (launch)](https://x.com/Alibaba_Qwen/status/2138184689110405281) · [Qwen blog](https://qwen.ai/blog?id=qwen-image-3.5) · [MarkTechPost](https://www.marktechpost.com/2026/12/30/alibaba-qwen-image-3-5-image-editing-model/)

---

## How good are Alibaba’s new Qwen-Audio-4 voice models?

**Short answer:** The text-to-speech model leads two independent English leaderboards, and the live voice model undercuts rivals on price. On **Dec 30**, Qwen released the Qwen-Audio-4 series: **Live**, a full-duplex model that listens and speaks at the same time; **ASR**, speech recognition in 153 languages with speaker labels; and **TTS**, speech generation in 138 languages with separate control of voice and style.

Qwen says Qwen-Audio-4-TTS “ranks #1 in English on both Speech Arena leaderboards” from Artificial Analysis and is “now available globally.” On the Provider Voice board it scores 1,370 Elo, close to its predecessor’s 1,366. The models are hosted only.

| Model | International list price |
|---|---|
| Qwen-Audio-4-Live | $0.039 per active minute ($0.0195 on standby) |
| GPT-Live-1.2 (OpenAI) | $0.05 per minute |
| Gemini Live Duplex 1 (Google) | $0.09 per minute |
| Qwen-Audio-4-TTS | $0.02 per 1K characters |
| Qwen-Audio-4-ASR | $0.108 per hour |

Live’s own benchmark claims, such as first place on 5 of 6 full-duplex metrics, come from Alibaba.

**Why it matters to you:** If you’re building voice agents or narration, a top-ranked English TTS model at a low price is worth testing against [ElevenLabs](/tools/elevenlabs/) and other providers. Check language coverage and latency for your use case before switching.

**Sources:** [Alibaba Qwen on X (launch)](https://x.com/Alibaba_Qwen/status/2138470285439598687) · [Alibaba Qwen on X (TTS rankings)](https://x.com/Alibaba_Qwen/status/2138474505819578682) · [MarkTechPost](https://www.marktechpost.com/2026/12/31/qwen-audio-4-live-asr-tts/)

---

## Why is Anthropic making security its top priority?

**Short answer:** Because stolen models would erase any lead, its CEO says. On the evening of **Dec 30** (US time), Dario Amodei wrote on X: “Anthropic is making security its top priority in the new year,” adding that the company has been moving “some of our best capabilities staff to security” and plans “to increase this prioritization even further in January.”

He wrote: “We have avoided being compromised by this week’s attacks, but who resists an attack and who falls prey to one can involve a lot of luck, and we know that our security needs to get much, much stronger in the near future.” A day earlier, Google said an attacker had stolen code for two Gemini 4 models, and Reuters reported, citing one source, that Anthropic saw unsuccessful hacking attempts around the same time.

Amodei said he agrees with critics that “having a lead is pointless if IP and models can simply be stolen,” and that the right response is to “greatly ramp up our investment in security, even if it slows down model development.” He added that Anthropic is “broadly supportive of legislation which ties the amount of available AI R&D compute to clear security milestones or standards.”

**Why it matters to you:** If labs shift top engineers and compute toward security, new model releases could come more slowly. Security incidents at AI companies can also affect the services built on them, so keep an eye on provider notices.

**Sources:** [Dario Amodei on X](https://x.com/DarioAmodei/status/2138418069097906601) · [The Next Web](https://thenextweb.com/news/amodei-anthropic-security-top-priority-2027) · [Reuters (exclusive)](https://www.reuters.com/business/media-telecom/anthropic-saw-unsuccessful-hacking-attempts-around-same-time-google-ai-breach-2026-12-30/)

---

## What can Xiaomi’s XR-2 robot model do?

**Short answer:** Xiaomi says it handles 200+ tasks from language instructions without fine-tuning, but nobody outside can test it yet. On **Dec 30**, Xiaomi Robotics published a technical blog and a GitHub repository for **Xiaomi-Robotics-2 (XR-2)**. The repository so far holds only a README and an Apache 2.0 license; the paper and weights are marked “coming soon.”

Xiaomi says XR-2 completed seven unseen real-world tasks in offices and homes, including retrieving a part from a 3D printer, even though its training data had no robot operating a 3D printer. At the Xiaomi EV Super Factory, two robots running XR-2 folded **3,294 boxes in 20 hours**; the blog gives no count of failed folds. In its own test of 48 tasks, each tried twice, XR-2 succeeded in 54.2% of trials. Xiaomi plans to open-source the model and offer API services, without a date. All real-world results are Xiaomi’s own.

**Why it matters to you:** General-purpose robot models are moving from demos toward factory floors, but a roughly 54% success rate on new tasks shows “works out of the box” isn’t the same as reliable. Wait for open weights and independent tests before judging the claims.

**Sources:** [Xiaomi-Robotics-2 on GitHub](https://github.com/XiaomiRobotics/Xiaomi-Robotics-2) · [Xiaomi Robotics technical blog](https://robotics.xiaomi.com/xiaomi-robotics-2.html)

---

## Can ChatGPT and Gemini drive a real car?

**Short answer:** Around cones in a parking lot, yes, but very slowly. On **Dec 30**, Axios reported that researchers at the startup Axiom Math connected frontier AI models to cameras from a $1,000 Comma AI kit and let them send steering, speed and braking commands, with no specific driving training. The project is called DrivingBench.

In the first round, in a Toyota Corolla, OpenAI’s **GPT-6 Astra** was the only language model to finish the course. In a second round, in a Tesla Model 3, Google’s **Gemini 4 Carbon** performed best on two courses. Both got perfect scores on separate closed-course tests. But Gemini 4 Carbon took **26 to 49 minutes** on courses a person finished in about **3 minutes**, and the models often stopped to think.

Jason Corso, a professor at the University of Michigan, said those limits make sweeping assessments difficult, but added: “it maybe brings into question the extent to which we need such big physical AI investments.” Nobody is suggesting the models are ready for public roads.

**Why it matters to you:** General AI models are starting to handle physical tasks they weren’t trained for. For now, though, speed and reliability are far from what real-world driving or robotics needs.

**Sources:** [Axios](https://www.axios.com/2026/12/30/ai-language-models-drive-car-test) · [404 Media](https://www.404media.co/these-tech-workers-made-chatgpt-drive-a-toyota-corolla/)

---

## What this means for you

Before you believe a model has “caught up,” check where its score came from: an independent leaderboard, a company’s internal test or a projection. For now, pick tools based on models you can actually use, since Grok 5 is still a closed beta. If your organization handles sensitive data, the US guidance gives security teams a clear order for replacing older encryption. And if you make images or voice content, Alibaba’s new hosted models are cheap enough to be worth a side-by-side test against your current tools.

- Compare the models you can use today on our [AI model comparison page](/models/).
- Weigh image tools in our guide to the [best AI image generators](/blog/best-ai-image-generators/).
- See how voice options stack up in our roundup of the [best AI voice generators](/blog/best-ai-voice-generators/).

---

*Education only. Reports based on unnamed sources, internal tests and projected scores may change; verify with the official sources above. Compare current model prices on our [models page](/models/) and browse the [AI tools directory](/tools/).*
