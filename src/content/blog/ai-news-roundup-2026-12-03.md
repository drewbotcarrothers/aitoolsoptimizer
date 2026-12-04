---
title: "AI News Roundup – December 3, 2026"
description: "Today’s AI news: US security agencies and eight tech giants urge a faster move to post-quantum encryption after AI labs disclosed new findings, and Cloudflare pulls its deadline to 2027; OpenAI keeps its models in Grok Build (formerly Cursor); DeepSeek sets limits on open releases; Perplexity stops an autonomous AI attacker; ChatGPTforce; OpenAI Foundation’s $100M program; Gemini API mid-conversation instructions; Google’s Pillowfort."
pubDate: 2026-12-03T15:40:00-05:00
tags: ["ai-news"]
relatedTools: ["cursor", "deepseek", "perplexity", "chatgpt", "gemini"]
sample: false
draft: false
---

## TL;DR

- **The US government told organizations to speed up their move to post-quantum encryption**, saying AI companies disclosed discoveries that affect “some cryptography currently in use.” Amazon, Anthropic, Apple, Cloudflare, Google, Microsoft, OpenAI and Oracle backed the call, and **Cloudflare moved its full post-quantum deadline from 2029 to 2027**.
- **OpenAI reversed its Cursor cutoff.** A new deal with SpaceX keeps OpenAI models, including Astra, in **Grok Build** (the new name for Cursor).
- **DeepSeek published a risk policy** that can stop it from releasing open weights for its most capable models.
- **Perplexity says it fought off an autonomous AI attacker** that was hunting for cloud credentials to reach frontier models on Amazon Bedrock.
- **Salesforce and OpenAI launched ChatGPTforce**, bringing Salesforce data, voice updates and Dots agents into ChatGPT and Slack.
- **The OpenAI Foundation committed $100 million** to “Frontier for All,” a program that embeds AI engineers in nonprofits.
- **Google’s Gemini API can now change system instructions mid-conversation** without breaking the prompt cache.
- **Google Labs launched Pillowfort**, an experimental app for building 2D and 3D games with Gemini 4.

**Today’s take:** AI is now good enough at math that it is changing the timeline for the encryption that protects everyone’s logins and payments. Nothing is broken today, but the people who run the internet just started moving faster.

---

<div class="video-embed" style="position:relative;width:100%;max-width:960px;aspect-ratio:16/9;margin:1.5rem 0;border-radius:12px;overflow:hidden;background:#000;">
  <iframe src="https://www.youtube-nocookie.com/embed/4m_lSffgHEg" title="The NSA's AI Encryption Warning, Explained" style="position:absolute;inset:0;width:100%;height:100%;border:0;" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
</div>

## Why are tech giants and the NSA urging new encryption now?

**Short answer:** Because AI models have started making discoveries that affect today’s encryption. In a joint statement on **Dec 2**, the US National Security Agency (NSA), the Cybersecurity and Infrastructure Security Agency (CISA) and the Office of the National Cyber Director said American AI companies “have disclosed discoveries that impact the security of some cryptography currently in use.” Their current assessment is that these advances “do not present an immediate and widespread threat,” but they want industry and government to “expeditiously upgrade” systems.

The NSA separately told owners and vendors of US national security systems to “immediately accelerate” their move to quantum-resistant encryption and to find and remove several older encryption methods. The Record reports the NSA also warned that adversaries are “already collecting encrypted information to decrypt once the capabilities become available.” The agencies and the companies did not say which AI lab made the disclosures or what exactly was found.

Shortly after, **Amazon, Anthropic, Apple, Cloudflare, Google, Microsoft, OpenAI and Oracle** said they “strongly support” moving to the NIST post-quantum standards “as soon as possible.” Cloudflare CEO Matthew Prince wrote on X: “Do not ignore this. Do not underestimate it. Yes, we were briefed on something. Yes, it’s a big deal,” and pointed to RSA and elliptic-curve cryptography, the math that protects most web traffic today (Axios).

On **Dec 3**, Cloudflare said it will be fully post-quantum in **2027**, two years earlier than its 2029 plan.

| Post-quantum moves, Dec 2–3, 2026 | What was said |
|---|---|
| NSA, CISA, ONCD | AI companies disclosed discoveries affecting “some cryptography currently in use”; no immediate, widespread threat; upgrade quickly |
| NSA (national security systems) | “Immediately accelerate” to quantum-resistant encryption; 3,072-bit RSA allowed as a stopgap where systems can’t upgrade yet |
| 8 companies | Amazon, Anthropic, Apple, Cloudflare, Google, Microsoft, OpenAI, Oracle back NIST post-quantum standards “as soon as possible” |
| Cloudflare | Fully post-quantum by end of 2027 (was 2029); 73% of human connections to it already use post-quantum encryption; first post-quantum certificates in early 2027, free |
| US deadlines (June executive order) | High-value systems on post-quantum keys by 2030 and signatures by 2031; agencies fully migrated by 2035 |

This comes two days after Anthropic published theoretical lattice-cryptography research, which we covered in [Tuesday’s roundup](/blog/ai-news-roundup-2026-12-01/). The Record notes it isn’t clear whether the agencies’ warning refers to that research.

**Why it matters to you:** You don’t need to change passwords or panic today. Keep your browser, phone and apps updated, because post-quantum protection arrives through software updates. If you run a website or company systems, ask your vendors for their post-quantum timeline; Cloudflare users can see how much of their traffic is already post-quantum in the dashboard.

**Sources:** [CISA joint statement](https://www.cisa.gov/news-events/news/joint-statement-recent-advances-cryptographic-and-cybersecurity-capabilities) · [Joint industry statement (OpenAI)](https://openai.com/index/joint-statement-post-quantum-cryptography/) · [Cloudflare](https://blog.cloudflare.com/project-quantum-leap/) · [The Record](https://therecord.media/cisa-oncd-nsa-cryptography-warnings-quantum-resistance-guidance) · [Axios](https://www.axios.com/2026/12/03/tech-giants-join-us-in-urgent-encryption-warning) · [CNBC](https://www.cnbc.com/2026/12/02/nsa-post-quantum-cryptography-ai-risk.html)

---

## Will OpenAI models stay in Cursor, now Grok Build?

**Short answer:** Yes. On **Dec 2**, OpenAI said it reached a new agreement with SpaceX that keeps OpenAI models available in **Grok Build (formerly [Cursor](/tools/cursor/))** and will “expand access to Astra models to more developers and businesses.” OpenAI says the deal puts stronger protections around how its models and their outputs can be used. Grok Build said the GPT-6 family, including Astra and Sol 6.2, will be available in the editor (Reuters). Neither company disclosed financial terms.

In August, OpenAI had said it would end Cursor’s access on Nov 12 after SpaceX bought the company; on Nov 12 it extended access instead. The Next Web notes Cursor’s CEO said in August that OpenAI models handled about **5%** of the tool’s traffic, and that the editor also runs SpaceX’s own [Grok](/tools/grok/) models.

**Why it matters to you:** If you code in Cursor with GPT models, you can keep your setup. The name has changed, so expect new branding in the app.

**Sources:** [OpenAI](https://openai.com/index/our-decision-on-cursor-following-its-acquisition-by-spacex/) · [Reuters via Investing.com](https://www.investing.com/news/stock-market-news/openai-reverses-plan-to-cut-spacexowned-grok-build-access-to-its-models-5063024) · [TechCrunch](https://techcrunch.com/2026/12/02/openai-reverses-cursor-cutoff-after-new-deal-with-spacex/) · [The Next Web](https://thenextweb.com/news/openai-spacex-deal-grok-build-cursor)

---

## Will DeepSeek stop releasing open models?

**Short answer:** Only its most capable ones, and only if they fail a safety bar. [DeepSeek](/tools/deepseek/) published a systemic risk policy that sorts each release by comparing it with other models in four risk areas: cyberattacks, chemical and biological threats, harmful manipulation, and AI escaping human control.

| DeepSeek release tier | What happens |
|---|---|
| Below the strongest open-weight model | Can be released |
| At or above the best open model, below frontier | Needs red-line analysis, mitigations, a test with safeguards removed and ethics-committee approval |
| At or above the frontier | Open weights may not ship unless the analysis shows a documented margin of safety |

DeepSeek says it tests download candidates **without** the safety filters it uses in its own app, because those filters don’t travel with released weights. It says it is still committed to open weights and will review the policy at least once a year.

**Why it matters to you:** If you rely on free DeepSeek downloads, future top models may arrive through DeepSeek’s app or API first, or not as open weights at all.

**Sources:** [Reuters via Investing.com](https://www.investing.com/news/economy-news/chinas-deepseek-sets-limits-on-opensource-models-as-global-ai-safety-fears-mount-5064966) · [Quartz](https://qz.com/deepseek-open-source-limits-safety-policy-120326) · [DeepSeek policy (PDF, Chinese)](https://static.deepseek.com/chat/transparency/a683d4a380e91fbd5582f08ac33b1afc314e51b3d335c5bdf1827cf536498e18.pdf)

---

## How did Perplexity stop an autonomous AI attacker?

**Short answer:** Its existing defenses held, and its own agent spotted the attack. [Perplexity](/tools/perplexity/) published a report on **Dec 2** about a roughly two-week campaign in late October and early November by an AI agent built on **Cairn**, an open-source hacking harness. The goal was cloud credentials that could reach two frontier AI models on Amazon Bedrock.

At its peak the agent sent about **48,000 requests in 13 minutes**, using **40+** throwaway accounts and about **290** proxy IP addresses. Perplexity Computer flagged it on Nov 2. Perplexity then found the attacker’s exposed server, which showed the same agent breaking into two unnamed companies; in one campaign it created **276** tasks for itself over **19.5 hours**. None of the three attacks got working Bedrock access, and Perplexity says no customer data was taken from it. It cautions that its view of the other breaches comes from the attacker’s own logs.

**Why it matters to you:** AI attackers comb code repos and Git history for leaked API keys. If you build with AI APIs, rotate old keys and keep them out of your code.

**Sources:** [Perplexity](https://www.perplexity.ai/hub/blog/how-perplexity-defended-against-an-autonomous-ai-attacker) · [BleepingComputer](https://www.bleepingcomputer.com/news/security/autonomous-ai-attack-targeted-perplexity-to-steal-cloud-credentials/) · [TechCrunch](https://techcrunch.com/2026/12/02/perplexity-caught-an-autonomous-ai-hacker-trying-to-steal-tokens/)

---

## What is ChatGPTforce?

**Short answer:** Salesforce inside [ChatGPT](/tools/chatgpt/). Announced **Dec 2**, the expanded Salesforce and OpenAI partnership lets sales, marketing and revenue teams review pipeline, prep meetings, build quotes and update records by voice in ChatGPT, using a new Salesforce MCP server that keeps existing permissions and approvals. OpenAI’s [Dots](/tools/openai-dots/) agents can watch key accounts around the clock and take assignments in Slack.

The enhanced Salesforce plugin, the Tableau plugin and MuleSoft MCP Bridge are available now; voice in Slackbot rolls out to eligible workspaces in early 2027. Salesforce also says marketers can now send conversion data to OpenAI’s ads platform. Customer West Monroe says automated weekly reporting saves it more than **13,000** hours a year.

**Why it matters to you:** If your company runs on Salesforce, check whether the plugin is enabled in your ChatGPT workspace; access depends on your plan and settings.

**Sources:** [Salesforce](https://www.salesforce.com/news/press-releases/2026/12/02/chatgptforce-announcement/) · [OpenAI Help Center](https://help.openai.com/en/articles/20001727-salesforce-plugin-in-chatgpt)

---

## What is OpenAI Foundation’s Frontier for All?

**Short answer:** A **$100 million** program for nonprofits. Launched **Dec 3**, it funds mission-driven organizations around the world to hire AI engineers as embedded two-year **OpenAI Foundation Fellows**, gives technical grants, and matches groups with experts from OpenAI to scope and build AI projects. The Foundation expects to support hundreds of organizations.

**Why it matters to you:** If you work at or volunteer for a nonprofit that has struggled to hire technical talent, this is worth watching for application details.

**Sources:** [OpenAI Foundation](https://openaifoundation.org/news/introducing-frontier-for-all)

---

## Can Gemini agents change their rules mid-conversation now?

**Short answer:** Yes, in preview. On **Dec 3**, Google added `system_input` steps to the Gemini API’s Interactions API, so developers can send new system instructions or add and remove function tools in the middle of a session without invalidating the prompt cache. It works with all Gemini 4 models (Carbon, Neon and Hydrogen), costs nothing extra beyond normal input tokens, and the newest instruction wins when rules conflict. Google says apps should still authorize every tool call on the backend.

**Why it matters to you:** If you build long-running [Gemini](/tools/gemini/) agents, you may cut cost and latency when permissions change mid-task. New to the concept? See [what a system prompt is](/blog/what-is-a-system-prompt-2026/).

**Sources:** [Google blog](https://blog.google/innovation-and-ai/models-and-research/gemini-models/gemini-api-mid-conversation-updates/) · [Gemini API release notes](https://aistudio.google.com/docs/changelog)

---

## What is Google’s Pillowfort?

**Short answer:** An experimental Google Labs app for making 2D and 3D games by describing them. Built with Monument Valley maker ustwo and other indie developers, Pillowfort uses Gemini 4 models, asks guided questions about gameplay and style, lets friends comment and sketch changes together, and can publish a game as a link, remix it or export a ZIP. It’s available to adults (18+) in the US, India, Japan, Mexico, Nigeria, Pakistan and the Philippines, with a waitlist elsewhere.

**Why it matters to you:** If you’ve wanted to prototype a game idea without coding, it’s an experiment worth trying in supported countries.

**Sources:** [TechCrunch](https://techcrunch.com/2026/12/03/googles-newest-app-is-a-collaborative-game-builder-pillowfort/)

---

## What this means for you

Security is the common thread today: the encryption under the internet is getting an earlier upgrade, and attackers are already using agents to look for loose keys. For most people that means turning on automatic updates and moving on. If you build with AI APIs or run company systems, this is a good week to rotate old keys, ask vendors when they’ll be post-quantum, and make sure your coding tools don’t depend on one model you can’t swap out.

- Check how your editor stacks up against other options in our [Cursor alternatives guide](/blog/cursor-alternatives-2026/).
- Set up safer AI workflows with our list of [AI tools for security engineers](/blog/best-ai-tools-for-security-engineers-2026/).
- Compare prices and context windows across providers on our [AI model comparison page](/models/).

---

*Education only. Prices, plans and availability can change; verify with the official sources above. Compare current model prices on our [models page](/models/) and browse the [AI tools directory](/tools/).*
