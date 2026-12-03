---
title: "AI News Roundup – December 2, 2026"
description: "Today’s AI news: OpenAI brings Dots, its proactive ChatGPT agent, to the $20 Plus plan worldwide; Google launches Gemini 4 Live and Live Translate; Claude goes on-premises with AWS AI Factories; Anthropic’s wellbeing study; Ai2’s MolmoWeb 2; DeepMind’s CellGemma; Apple lists 481 trade secrets."
pubDate: 2026-12-02T15:40:00-05:00
tags: ["ai-news"]
relatedTools: ["openai-dots", "chatgpt", "gemini", "claude"]
sample: false
draft: false
---

## TL;DR

- **OpenAI brought Dots to ChatGPT Plus worldwide.** Its proactive agent, which most people could only get on the **$100-a-month** Pro plan, now comes with the **$20** Plus plan, including in the EEA, the UK and Switzerland.
- **Google launched Gemini 4 Live and Gemini 4 Live Translate.** Google says Live starts talking in **0.39 seconds**, more than 3x faster than before, and Live Translate covers **70+** languages.
- **Claude can now run on-premises.** AWS AI Factories deliver Claude models inside customers’ own data centers, and Claude Managed Agents for Amazon Bedrock is in preview.
- **Anthropic studied about 2,000 Claude users** and found that people who used AI more deliberately reported higher wellbeing.
- **Ai2 released MolmoWeb 2**, open web-browsing agents in 4B, 9B and 27B sizes.
- **Google DeepMind released CellGemma**, an open model that predicts how human cells respond to drugs.
- **Apple now says OpenAI took at least 481 of its trade secrets** in an amended court filing.

**Today’s take:** the AI assistant that works for you in the background just got 80% cheaper to try. The catch is the same one as always with agents: you still have to decide what it may do without asking.

---

<div class="video-embed" style="position:relative;width:100%;max-width:960px;aspect-ratio:16/9;margin:1.5rem 0;border-radius:12px;overflow:hidden;background:#000;">
  <iframe src="https://www.youtube-nocookie.com/embed/Eq_0hcWCJzc" title="ChatGPT Dots Now Included in $20 Plus" style="position:absolute;inset:0;width:100%;height:100%;border:0;" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
</div>

## What are ChatGPT Dots, and who gets them now?

**Short answer:** Dots are ChatGPT’s always-on personal agents, and as of Dec 2 they are part of **ChatGPT Plus** worldwide. OpenAI says [Dots](/tools/openai-dots/) are now available globally on **Plus, Pro, Business Standard and Business Premium**, including the European Economic Area, the UK and Switzerland, and are turned on by default for ChatGPT Enterprise. 9to5Mac notes that Dots previously required the **$100-a-month** plan for most users. Plus access is rolling out gradually, so you may not see it yet.

Each dot has its own cloud computer, learns your preferences and keeps working between conversations. OpenAI’s examples include catching an unexpected jump in your internet bill, spotting a price drop on something you bought and starting a refund request once you approve, and tracking follow-ups across email and Slack.

| Dots on Dec 2, 2026 | What OpenAI and press reports say |
|---|---|
| Plans | Plus ($20/mo), Pro, Business Standard, Business Premium; on by default in Enterprise |
| Regions | Worldwide, now including the EEA, UK and Switzerland |
| Usage | “Temporarily extended” on Plus, Pro and Business (no end date given); Codex and ChatGPT Work tasks a dot starts count toward your plan’s usage |
| Enterprise | Free through Jan 13, 2027; billing starts Jan 14, 2027 |
| Apps | 10,000+ plugins; Google, Microsoft or iCloud email and calendar; Google Drive |
| New | Activity view, logins via 1Password or ChatGPT Password Manager (with approval), ChatGPT Wallet checkout (US Plus and Pro, every purchase approved) |
| Coming soon | A dot email address; help during meetings |

OpenAI says dots now check in less often for permissions you’ve already given, but still ask before important actions. Texting a dot through iMessage or RCS stays limited to eligible Pro users. TechCrunch reports ChatGPT now has **1.2 billion** weekly users and more than **100 million** paying subscribers.

**Why it matters to you:** If you already pay $20 for Plus, you can now try an agent that watches for things on your behalf without upgrading. Start with one narrow, low-risk job (like flagging bill increases), keep purchase approvals on, and check how much of your plan’s usage it eats before giving it more.

**Sources:** [OpenAI](https://openai.com/index/bringing-dots-to-more-people-in-chatgpt/) · [OpenAI Help Center](https://help.openai.com/en/articles/20001530-getting-started-with-your-dot) · [TechCrunch](https://techcrunch.com/2026/12/02/openai-rolls-out-dots-agent-to-chatgpt-plus/) · [9to5Mac](https://9to5mac.com/2026/12/02/openai-just-made-chatgpt-dots-way-more-affordable-while-vastly-expanding-availability/)

---

## What’s new in Gemini 4 Live and Gemini 4 Live Translate?

**Short answer:** Faster voice AI and faster live translation. Google says **Gemini 4 Live** cuts time to first audio by more than 3x versus Gemini 3.8 Live, to **0.39 seconds** (from over a second). At its high thinking level it scores **79.6%** on the Tau Voice v2 benchmark, up from **65.1%**. Developers can adjust thinking levels, turn on **proactive video** (the model watches a camera or screen feed and speaks up when something changes) and choose from **2,000+** preset voices; custom voice replication is limited to Tier 3 API projects with consent checks.

**Gemini 4 Live Translate** works across **70+** languages. Ars Technica reports its start delay fell from **3.2 seconds** to **1.83 seconds**, and its translation-quality score rose to **0.64** from **0.54** (Qwen 3.8 scored **0.66** in Google’s tests, with almost twice the latency).

| Where it’s rolling out | Gemini 4 Live | Gemini 4 Live Translate |
|---|---|---|
| Consumers | [Gemini](/tools/gemini/) app, Search Live, Google’s eyewear (Dec 10) | Google Translate app (Android, iOS, any headphones), Google Meet for eligible subscribers, eyewear |
| Developers | Antigravity, Google AI Studio, Gemini Live API (preview) | Gemini Live API, Google AI Studio |
| Business | Gemini for business (coming soon) | Gemini for business (coming soon), Meet for eligible Workspace plans |

All audio from both models carries Google’s invisible **SynthID** watermark.

**Why it matters to you:** If you travel or work across languages, try live translation in the Google Translate app with your own headphones. If you build voice agents, the lower latency and adjustable thinking are worth testing against your current setup.

**Sources:** [Google blog](https://blog.google/innovation-and-ai/models-and-research/gemini-models/gemini-4-live-gemini-4-live-translate/) · [Gemini 4 Audio model card](https://deepmind.google/models/model-cards/gemini-4-audio/) · [Ars Technica](https://arstechnica.com/ai/2026/12/google-reveals-gemini-4-live-and-gemini-4-live-translate-with-a-major-speed-boost/)

---

## Can companies now run Claude in their own data centers?

**Short answer:** Yes, through AWS. AWS and Anthropic say **AWS AI Factories** now deliver [Claude](/tools/claude/) models, including Opus, Sonnet, Haiku and Fable, inside customers’ own data centers through the same Amazon Bedrock APIs, with prompts and completions processed on-site. AWS installs and runs the hardware (Trainium or Nvidia GPUs); customers provide the space and power. AWS says its **Nitro v7** system blocks operator access, and that neither AWS nor model providers use customer content for training. Akbank, Forlex and Petrobras are among the early organizations. AWS’s own update says OpenAI models are also available in AI Factories, with availability varying by country.

AWS also put **Claude Managed Agents for Amazon Bedrock** into preview in **14** AWS Regions. There’s no extra charge for the agent service itself; you pay for the Claude models and AWS resources your agents use.

**Why it matters to you:** If you work in a bank, law firm, government or other regulated field where data can’t leave your building, Claude and teams using [Claude Code](/tools/claude-code/) may now be an option your IT and compliance teams can approve.

**Sources:** [About Amazon](https://www.aboutamazon.com/news/aws/aws-anthropic-claude-on-premises-managed-agents) · [AWS What’s New: AI Factories](https://aws.amazon.com/about-aws/whats-new/2026/12/ai-factories-frontiermodels-on-premises/) · [AWS What’s New: Claude Managed Agents](https://aws.amazon.com/about-aws/whats-new/2026/12/claude-managed-agents-amazon-bedrock-preview/)

---

## Does how you use AI affect your wellbeing?

**Short answer:** Anthropic’s new study suggests *how* you use it matters. Anthropic ran a paid study of about **2,000** Claude users, following up with about **600** of them six months later. People who said they used AI more deliberately (choosing it for a task rather than reaching for it out of habit) scored higher on all four measures: self-knowledge (**r = 0.36**), relationships (**0.29**), confidence in their skills (**0.21**) and life satisfaction (**0.17**).

| Wellbeing measure | Correlation with intentional use |
|---|---|
| Self-knowledge | 0.36 |
| Relationships | 0.29 |
| Capabilities | 0.21 |
| Life satisfaction | 0.17 |

Anthropic stresses the study is observational, so it can’t show cause and effect, and that it wrote its own questions rather than using validated clinical scales.

**Why it matters to you:** Before you open a chatbot, decide what you want from it. It’s a cheap habit, and this study links it with better outcomes.

**Sources:** [Anthropic](https://www.anthropic.com/research/wellbeing-ai-use) · [The Next Web](https://thenextweb.com/news/anthropic-wellbeing-study-claude-users-intentional-use)

---

## What is MolmoWeb 2?

**Short answer:** A family of fully open AI agents that browse websites like a person does. The Allen Institute for AI (Ai2) released **MolmoWeb 2** in **4B, 9B and 27B** sizes, with weights, training data and code. Ai2 says the 27B model reaches **75.3%** on the Online-Mind2Web benchmark (up from 64.8% before reinforcement learning) and fully completes **46.0%** of long browsing tasks on Odysseys, ahead of Claude Opus 4.6’s reported **44.5%**. It refuses **95.5%** of harmful requests on Ai2’s refusal test. The models are Apache 2.0 licensed for research and educational use.

**Why it matters to you:** Developers who want a browser agent they can inspect and run themselves now have a stronger open starting point than before.

**Sources:** [Ai2 blog](https://allenai.org/blog/molmoweb2) · [Hugging Face model card](https://huggingface.co/allenai/molmoweb2_27B)

---

## What is Google DeepMind’s CellGemma?

**Short answer:** An open model that predicts how human cells react to treatments. Released Dec 1, **CellGemma** is built on the Gemma 4 E4B architecture, small enough to run on a single workstation GPU, and was trained on more than **564 million** cell states. Google says it helped researchers find drugs that made previously resistant tumor cells vulnerable to CAR T immunotherapy, a result checked in the lab. It’s available under Apache 2.0 for research only, not clinical use.

**Why it matters to you:** It’s an early-stage lab finding, not a treatment, but it shows small open models doing serious science on affordable hardware.

**Sources:** [Google blog](https://blog.google/innovation-and-ai/models-and-research/google-deepmind/cellgemma/) · [Hugging Face](https://huggingface.co/google/cellgemma-e4b)

---

## What is Apple now claiming against OpenAI?

**Short answer:** That OpenAI took at least **481** of its trade secrets. In an amended complaint filed in federal court in San Jose, Apple says Tang Tan, the former Apple executive who is now OpenAI’s chief hardware officer, moved tens of thousands of confidential files to a personal machine and cloned his work laptop before leaving in 2024. Apple calls the list “the tip of the iceberg.” OpenAI denies the claims, points to its own countersuit, and has agreed not to use any of the secrets Apple says were taken while the case goes on. The trial is set for July 19, 2027.

**Why it matters to you:** Nothing changes for ChatGPT users today, but the case could affect when OpenAI’s planned hardware devices reach the market.

**Sources:** [The Next Web](https://thenextweb.com/news/apple-openai-481-trade-secrets-tang-tan-amended-complaint) · [The Verge](https://www.theverge.com/tech/1048513/apple-filed-an-amended-complaint-in-its-trade-secrets-lawsuit-against-openai) · [Engadget](https://www.engadget.com/2331910/apple-claims-in-court-filing-that-openai-stole-481-trade-secrets/)

---

## What this means for you

Agents that act on their own are moving out of premium plans and into the everyday tools people already pay for. Before switching one on, write down the single job you want it to do and what it must always ask you about first, then check after a week whether it actually saved you time. If your company has held back on AI because of where data lives, it’s worth asking your IT team to look again.

- Compare what each ChatGPT plan includes with our [ChatGPT pricing guide](/blog/chatgpt-pricing-explained-2026/).
- Get the basics on how agents plan and act in [what an AI agent is](/blog/what-is-an-ai-agent-2026/).
- Weigh the big three assistants in [ChatGPT vs Gemini vs Claude](/blog/chatgpt-vs-gemini-vs-claude-2026/).

---

*Education only. Prices, plans and availability can change; verify with the official sources above. Compare current model prices on our [models page](/models/) and browse the [AI tools directory](/tools/).*
