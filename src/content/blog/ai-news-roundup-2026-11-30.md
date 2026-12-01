---
title: "AI News Roundup – November 30, 2026"
description: "Today’s AI news: Anthropic delays its next model’s pretraining to January and adopts a 14-day wait before using new models to build better AI; OpenAI calls for limits on superintelligence; Siri AI gets news publishers; Google adds a Search AI-training opt-out; AWS launches Quick Docs; OpenAI retires Agent Builder; Mistral’s Clipstral."
pubDate: 2026-11-30T15:40:00-05:00
tags: ["ai-news"]
relatedTools: ["claude", "chatgpt", "gemini"]
sample: false
draft: false
---

## TL;DR

- **Anthropic pushed back pretraining its next model by at least six weeks**, from November to January, to harden security and alignment. It will also wait **14 days** before using any new frontier model on research to make future models more capable.
- **OpenAI proposed evolving limits** on how far superintelligence can exceed people, with safeguards required before passing capability thresholds.
- **Apple signed news publishers** including AP, BBC, CNN and The Washington Post to feed Siri AI answers, with links back to sources.
- **Google is adding a setting** to keep Search history on while opting future Search, Maps and Shopping activity out of generative AI training.
- **AWS announced Quick Docs, Quick Sheets and Quick Slides**, office apps built for people and AI agents to edit together.
- **OpenAI’s Agent Builder and Evals products are no longer available from today**, Nov 30.
- **Mistral released Clipstral**, a **1.24B**-parameter open-weight model for searching images and videos with text.

**Today’s take:** Two of the biggest labs spent Monday talking about brakes, while everyone else kept shipping. The practical news for most people is in the settings and shutdowns.

---

<div class="video-embed" style="position:relative;width:100%;max-width:960px;aspect-ratio:16/9;margin:1.5rem 0;border-radius:12px;overflow:hidden;background:#000;">
  <iframe src="https://www.youtube-nocookie.com/embed/irmVDs9vBUc" title="Anthropic Just Delayed Its Next AI Model to January" style="position:absolute;inset:0;width:100%;height:100%;border:0;" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
</div>

## Why did Anthropic delay its next AI model?

**Short answer:** To raise its own safety bar first. In an essay published Monday, Anthropic CEO **Dario Amodei** said the company delayed pretraining its next model by **at least six weeks, from November to January**, “primarily in order to give us time to improve the security guarding its model weights and the quality of its alignment.” Reuters reports Anthropic will extend the delay if it isn’t satisfied with its progress by January. Amodei said the delay wasn’t caused by any safety or security incident.

| What Anthropic is doing | Detail from the essay |
|---|---|
| Pretraining delay | Next model pushed **at least 6 weeks**, November → January |
| Self-improvement “speed limit” | For the first **14 days** after training a frontier model, it won’t be used on research to make future models more capable (experiment) |
| Staffing | Dozens of technical staff already moved from RL, pretraining and inference to alignment, security, monitoring and safeguards; **over 100 more** now moving |
| Security | Found and fixed **over 18,000** security issues in internal systems |
| What it asks of lawmakers | A **60–90 day** waiting period, mandatory testing, and blocking models that pass capability thresholds without matching safety |

Amodei notes that 14 days is much shorter than the 60-plus days he wants in law, and that smaller-scale internal R&D hasn’t paused, which will make up “some (but far from all)” of the delay.

**Why it matters to you:** If you use [Claude](/tools/claude/), today’s models keep working as before, but don’t plan around a big next-generation upgrade before the delay plays out. Pick tools for what they can do now.

**Sources:** [Dario Amodei, “We Must Pace the Frontier, Part 2”](https://darioamodei.com/post/we-must-pace-the-frontier-part-2) · [Reuters (via Investing.com)](https://www.investing.com/news/stock-market-news/anthropic-to-adopt-waiting-period-before-using-frontier-ai-to-improve-future-ai-models-5056133) · [TechCrunch](https://techcrunch.com/2026/11/30/anthropic-delays-its-next-ai-model-as-amodei-calls-for-laws-to-slow-the-frontier/)

---

## What limits is OpenAI proposing for superintelligence?

**Short answer:** Limits that loosen only as safety is proven. In a post signed by **Sam Altman, Greg Brockman and OpenAI**, the company proposed two principles: “evolving limits on how smart superintelligence becomes relative to people,” and that progress beyond each capability threshold should require showing sufficient safeguards. OpenAI says perplexity, which it calls its “closest approximation of model IQ,” is the most promising shared yardstick, and it will publish its perplexity progress over time. It also said it paused training and evaluation of its most capable models in September for safety and security work.

**Why it matters to you:** Both leading labs now say publicly that they’ll slow down at the frontier. For [ChatGPT](/tools/chatgpt/) users, nothing changes today; it’s a signal about how future upgrades may be gated.

**Sources:** [OpenAI](https://openai.com/index/people-must-remain-in-control-of-the-future) · [Reuters (via Investing.com)](https://www.investing.com/news/stock-market-news/openai-calls-for-shared-ai-safety-standards-as-anthropic-tightens-safeguards-5056617)

---

## Which news outlets will Siri AI use?

**Short answer:** A long list that starts with the Associated Press, BBC, CNN, The Guardian and The Washington Post. Apple announced commercial partnerships so that “past and real-time reporting” from these and other publishers, including The Atlantic, Axios, Condé Nast, Hearst, the Los Angeles Times and USA TODAY Co., feeds Siri AI’s world-knowledge answers. Responses include links to the sources used. Apple says more global and regional publishers will join. Terms weren’t disclosed.

Siri AI is in beta on Apple Intelligence devices running iOS 27.2 or later (and matching iPadOS, macOS, watchOS and visionOS versions). It isn’t available in the EU on iOS, iPadOS and watchOS. Some server-side features have daily limits, and Apple says expanded access will cost extra in the future.

**Why it matters to you:** Current-events answers from Siri should now cite named outlets. Tap the source link before you repeat a claim.

**Sources:** [Apple Newsroom](https://www.apple.com/newsroom/2026/11/apple-partnerships-expand-access-to-news-content-in-siri-ai-responses/) · [TechCrunch](https://techcrunch.com/2026/11/30/apple-strikes-deals-with-news-publishers-to-make-siri-ai-more-useful/)

---

## How do you stop Google using your searches to train AI?

**Short answer:** With a new switch that’s rolling out now. Google says you’ll be able to keep **Search Services History** on and opt out of having your **future** activity in Search, Maps and Shopping used to train generative AI models. The setting is rolling out globally over the coming months and lives on your Search Services History page.

**Why it matters to you:** If you use Google Search, AI Mode or [Gemini](/tools/gemini/)-powered features and care about training, check the setting in My Activity. It applies to future activity only; delete older history separately if you want it gone.

**Sources:** [Google Blog](https://blog.google/products-and-platforms/products/search/search-services-history-controls/) · [Google Search Help](https://support.google.com/websearch/answer/17024959?hl=en)

---

## What are AWS Quick Docs, Sheets and Slides?

**Short answer:** Amazon’s AI-first office apps. Announced at re:Invent, they’re documents, spreadsheets and presentations where AI agents can keep data up to date, leave and answer comments, and make tracked edits, with the agent’s own cursor showing where it’s working. Quick Docs opens in preview for customers in **December**; AWS says the technology behind it is already used by more than **150,000** Amazon employees each month. Quick Sheets and Quick Slides follow in preview in **January 2027**.

**Why it matters to you:** If your company runs on AWS, another option to Microsoft and Google office suites is coming. It’s preview only, so wait for pricing and real-world reviews before you plan a switch.

**Sources:** [About Amazon](https://www.aboutamazon.com/news/aws/aws-quick-ai-for-work) · [TechCrunch](https://techcrunch.com/2026/11/30/amazon-launches-ai-native-docs-sheets-and-slides-to-challenge-microsoft-and-google/)

---

## Which OpenAI developer tools shut down today?

**Short answer:** Agent Builder and Evals. OpenAI said in June that from **Nov 30, 2026** onward, Agent Builder and Evals “will no longer be available on the OpenAI platform.” It recommends the Agents SDK for workflows that should continue as code, and Workspace Agents in ChatGPT for prompt-driven use cases. OpenAI is also deprecating reusable prompt objects in the API and has published a migration guide.

**Why it matters to you:** If anything you built depends on these, check it today and move it to the Agents SDK or your own code.

**Sources:** [OpenAI (AgentKit post, June 3 update)](https://openai.com/index/introducing-agentkit/) · [OpenAI docs: migrate from prompt objects](https://developers.openai.com/api/docs/guides/prompting/migrate-from-prompt-object)

---

## What is Mistral’s Clipstral?

**Short answer:** An open-weight model for searching photos and videos with words. **Mistral Multimodal Embed**, nicknamed Clipstral, is a **1.24B**-parameter dual encoder that puts images, videos and multilingual text into one shared **1,024**-dimension embedding space. Mistral says it can be used for cross-modal search, zero-shot image and video classification, deduplication and dataset curation, and that it outperforms larger models on zero-shot image and video retrieval.

**Why it matters to you:** If you need to search a large photo or video library by description, this is a small model you can download and run yourself. Test it on your own files first.

**Sources:** [Mistral](https://mistral.ai/news/mistral-multimodal-embed/) · [Hugging Face model card](https://huggingface.co/mistralai/Mistral-Multimodal-Embed-1B)

---

## What this means for you

The labs slowing down won’t change the tools you use this week, so choose them for what they do today instead of waiting on the next model. The changes you can act on now are small: look for Google’s new training switch in My Activity, and if you or your team built anything on OpenAI’s Agent Builder or Evals, confirm it still runs. When an AI answer cites a news outlet, open the link before you trust or share it.

- Weigh today’s Claude on its current strengths in our [Claude review](/blog/claude-review-2026/).
- Understand what labs mean by alignment with our [AI safety and alignment explainer](/blog/what-is-ai-safety-alignment-2026/).
- See what powers photo and video search like Clipstral in [what embeddings are](/blog/what-is-embeddings-in-ai-2026/).

---

*Education only. Prices, plans and availability can change; verify with the official sources above. Compare current model prices on our [models page](/models/) and browse the [AI tools directory](/tools/).*
