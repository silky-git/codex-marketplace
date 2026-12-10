<template>
    <div>
        <div class="vh-grad-bar vh-a1"></div>

        <!-- Page header -->
        <div class="vh-ph vh-a1">
            <div>
                <div class="db-breadcrumb">
                    <span>{{ $t('hub.dashboardTitle') }}</span>
                    <span class="db-sep">›</span>
                    <span>{{ $t('hub.aiSuggestions') }}</span>
                </div>
                <div
                    class="vh-ph-title"
                    style="display:flex;align-items:center;gap:9px;"
                >
                    <svg
                        width="20"
                        height="20"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="var(--vh-accent)"
                        stroke-width="1.8"
                    >
                        <path d="M12 2L2 7l10 5 10-5-10-5z" />
                        <path d="M2 17l10 5 10-5" />
                        <path d="M2 12l10 5 10-5" />
                    </svg>
                    {{ $t('hub.aiSuggestions') }}
                </div>
                <div class="vh-ph-sub">
                    Actionable, evidence-backed recommendations.
                </div>
            </div>
            <div
                style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;"
            >
                <select class="ai-sel" v-model="sortBy">
                    <option value="urgency">Urgency</option>
                    <option value="impact">Impact</option>
                    <option value="confidence">Confidence</option>
                </select>
                <button class="vh-btn pri" type="button" @click="applyAll">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2">
                        <polyline points="20 6 9 17 4 12" />
                    </svg>
                    Apply All
                </button>
            </div>
        </div>

        <!-- Toast -->
        <transition name="toast">
            <div v-if="toastMsg" class="ai-toast vh-a2">
                <svg
                    width="16"
                    height="16"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="#0AA96A"
                    stroke-width="2.5"
                >
                    <circle cx="12" cy="12" r="10" />
                    <polyline points="9 12 11 14 15 10" />
                </svg>
                {{ toastMsg }}
                <button class="toast-close" @click="toastMsg = ''">×</button>
            </div>
        </transition>

        <!-- Module tabs -->
        <div class="ai-tabs vh-a2">
            <button
                v-for="tab in moduleTabs"
                :key="tab.key"
                class="ai-tab"
                :class="{ active: activeModule === tab.key }"
                @click="activeModule = tab.key"
            >
                <span class="tab-icon" v-html="tab.iconSvg"></span>
                {{ tab.label }}
                <span
                    class="tab-badge"
                    :class="{ 'tab-badge-active': activeModule === tab.key }"
                    >{{ tab.count }}</span
                >
            </button>
        </div>

        <!-- ── Customer Issues view ── -->
        <div v-if="activeModule === 'issues'" class="vh-a3">
            <div class="issues-header">
                <div
                    style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;"
                >
                    <span
                        style="font-size:12px;color:var(--vh-text3);font-weight:600;"
                        >Status:</span
                    >
                    <button
                        v-for="f in issueStatusFilters"
                        :key="f.key"
                        class="filter-pill"
                        :class="{ active: activeIssueStatus === f.key }"
                        @click="activeIssueStatus = f.key"
                    >
                        <span
                            v-if="f.dot"
                            class="fp-dot"
                            :style="{ background: f.dot }"
                        ></span>
                        {{ f.label }}
                    </button>
                </div>
                <div
                    style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;"
                >
                    <span
                        style="font-size:12px;color:var(--vh-text3);font-weight:600;"
                        >Severity:</span
                    >
                    <button
                        v-for="f in issueSeverityFilters"
                        :key="f.key"
                        class="filter-pill"
                        :class="{ active: activeIssueSeverity === f.key }"
                        @click="activeIssueSeverity = f.key"
                    >
                        <span
                            v-if="f.dot"
                            class="fp-dot"
                            :style="{ background: f.dot }"
                        ></span>
                        {{ f.label }}
                    </button>
                </div>
            </div>

            <!-- Issues summary bar -->
            <div class="issues-summary">
                <div v-for="st in issueStats" :key="st.label" class="iss-stat">
                    <div class="iss-stat-val" :style="{ color: st.color }">
                        {{ st.val }}
                    </div>
                    <div class="iss-stat-lbl">{{ st.label }}</div>
                </div>
            </div>

            <!-- Issues list + detail panel -->
            <div class="ai-layout">
                <div class="ai-cards">
                    <transition-group name="card-list" tag="div">
                        <div
                            v-for="issue in filteredIssues"
                            :key="issue.id"
                            class="ai-card issue-card"
                            :class="{ selected: selectedIssueId === issue.id }"
                            @click="selectedIssueId = issue.id"
                        >
                            <div class="ac-header">
                                <div
                                    style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;"
                                >
                                    <span
                                        class="priority-badge"
                                        :class="issue.severity"
                                        >{{ issue.severity }}</span
                                    >
                                    <span
                                        class="issue-status-badge"
                                        :class="issue.status"
                                        >{{
                                            issueStatusLabel(issue.status)
                                        }}</span
                                    >
                                    <span class="ac-title">{{
                                        issue.title
                                    }}</span>
                                </div>
                                <div
                                    style="display:flex;align-items:center;gap:8px;flex-shrink:0;"
                                >
                                    <span class="ac-time">{{
                                        issue.time
                                    }}</span>
                                    <span
                                        class="sla-badge"
                                        :class="
                                            issue.slaBreach ? 'breach' : 'ok'
                                        "
                                    >
                                        {{
                                            issue.slaBreach
                                                ? 'SLA Breached'
                                                : 'Within SLA'
                                        }}
                                    </span>
                                </div>
                            </div>

                            <div style="margin:8px 0 2px;">
                                <span class="ac-tag">
                                    <svg
                                        width="11"
                                        height="11"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                    >
                                        <path
                                            d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"
                                        />
                                        <circle cx="9" cy="7" r="4" />
                                    </svg>
                                    {{ issue.customer }}
                                </span>
                                <span
                                    class="ac-tag"
                                    style="margin-inline-start:6px;"
                                >
                                    <svg
                                        width="11"
                                        height="11"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                    >
                                        <path
                                            d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"
                                        />
                                    </svg>
                                    {{ issue.ticket }}
                                </span>
                            </div>

                            <p
                                class="issue-desc"
                                v-html="replaceSar(issue.description)"
                            ></p>

                            <div class="ac-details">
                                <div
                                    v-for="row in issue.details"
                                    :key="row.label"
                                    class="ac-row"
                                >
                                    <span class="ac-row-label">{{
                                        row.label
                                    }}</span>
                                    <span
                                        class="ac-row-val"
                                        v-html="replaceSar(row.value)"
                                    ></span>
                                </div>
                            </div>

                            <div
                                style="display:flex;gap:7px;flex-wrap:wrap;margin:10px 0 12px;"
                            >
                                <span
                                    v-for="c in issue.tags"
                                    :key="c"
                                    class="ac-chip"
                                    v-html="replaceSar(c)"
                                ></span>
                            </div>

                            <div class="ac-actions" @click.stop>
                                <button
                                    class="ac-btn approve"
                                    @click="resolveIssue(issue.id)"
                                >
                                    <svg
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke-width="2.2"
                                    >
                                        <polyline points="20 6 9 17 4 12" />
                                    </svg>
                                    Resolve
                                </button>
                                <button
                                    class="ac-btn edit"
                                    @click="assignIssue(issue.id)"
                                >
                                    <svg
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke-width="2"
                                    >
                                        <path
                                            d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"
                                        />
                                        <circle cx="9" cy="7" r="4" />
                                        <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                    </svg>
                                    Assign
                                </button>
                                <button
                                    class="ac-btn snooze"
                                    @click="escalateIssue(issue.id)"
                                >
                                    <svg
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke-width="2"
                                    >
                                        <polyline points="18 15 12 9 6 15" />
                                    </svg>
                                    Escalate
                                </button>
                                <button
                                    class="ac-btn dismiss"
                                    @click="dismissIssue(issue.id)"
                                >
                                    Dismiss
                                </button>
                            </div>
                        </div>
                    </transition-group>
                    <div v-if="filteredIssues.length === 0" class="ai-empty">
                        <svg
                            width="36"
                            height="36"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="var(--vh-text3)"
                            stroke-width="1.5"
                        >
                            <circle cx="12" cy="12" r="10" />
                            <polyline points="9 12 11 14 15 10" />
                        </svg>
                        <div
                            style="margin-top:10px;color:var(--vh-text2);font-weight:600;"
                        >
                            No unresolved issues
                        </div>
                        <div
                            style="font-size:12px;color:var(--vh-text3);margin-top:4px;"
                        >
                            All customer issues have been resolved.
                        </div>
                    </div>
                </div>

                <!-- Issue detail panel -->
                <div class="ai-evidence" v-if="selectedIssue">
                    <div class="ev-title">Issue Detail</div>
                    <div class="ev-sub">
                        {{ selectedIssue.customer }} ·
                        {{ selectedIssue.ticket }}
                    </div>
                    <div class="issue-timeline">
                        <div class="itl-title">Timeline</div>
                        <div
                            v-for="ev in selectedIssue.timeline"
                            :key="ev.time"
                            class="itl-row"
                        >
                            <div class="itl-dot" :class="ev.type"></div>
                            <div>
                                <div class="itl-event">{{ ev.event }}</div>
                                <div class="itl-time">{{ ev.time }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="ev-section-title" style="margin-top:16px;">
                        Impact
                    </div>
                    <div class="ev-metrics">
                        <div
                            v-for="m in selectedIssue.impact"
                            :key="m.label"
                            class="ev-metric-row"
                        >
                            <span class="ev-m-label">{{ m.label }}</span>
                            <span
                                class="ev-m-val"
                                :style="m.color ? { color: m.color } : {}"
                                v-html="replaceSar(m.value)"
                            ></span>
                        </div>
                    </div>
                    <div class="ev-section-title" style="margin-top:16px;">
                        Suggested Resolution
                    </div>
                    <div
                        class="resolution-box"
                        v-html="replaceSar(selectedIssue.resolution)"
                    ></div>
                </div>
                <div class="ai-evidence ev-placeholder" v-else>
                    <div style="text-align:center;padding:40px 0;">
                        <svg
                            width="32"
                            height="32"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="var(--vh-text3)"
                            stroke-width="1.5"
                        >
                            <path
                                d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"
                            />
                        </svg>
                        <div
                            style="margin-top:10px;font-size:13px;color:var(--vh-text3);"
                        >
                            Select an issue<br />to see details
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── Main suggestions view ── -->
        <div v-else>
            <div class="ai-filters vh-a3">
                <div
                    style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;"
                >
                    <span
                        style="font-size:12px;color:var(--vh-text3);font-weight:600;"
                        >Filter:</span
                    >
                    <button
                        v-for="f in priorityFilters"
                        :key="f.key"
                        class="filter-pill"
                        :class="{ active: activePriority === f.key }"
                        @click="activePriority = f.key"
                    >
                        <span
                            v-if="f.dot"
                            class="fp-dot"
                            :style="{ background: f.dot }"
                        ></span>
                        {{ f.label }}
                    </button>
                </div>
                <div
                    style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;"
                >
                    <span
                        style="font-size:12px;color:var(--vh-text3);font-weight:600;"
                        >Type:</span
                    >
                    <button
                        v-for="t in typeFilters"
                        :key="t.key"
                        class="filter-pill"
                        :class="{ active: activeType === t.key }"
                        @click="activeType = t.key"
                    >
                        {{ t.label }}
                    </button>
                </div>
            </div>

            <div class="ai-layout vh-a3">
                <div class="ai-cards">
                    <transition-group name="card-list" tag="div">
                        <div
                            v-for="s in filteredSuggestions"
                            :key="s.id"
                            class="ai-card"
                            :class="{ selected: selectedId === s.id }"
                            @click="selectedId = s.id"
                        >
                            <div class="ac-header">
                                <div
                                    style="display:flex;align-items:center;gap:9px;flex-wrap:wrap;"
                                >
                                    <span
                                        class="priority-badge"
                                        :class="s.priority"
                                        >{{ s.priority }}</span
                                    >
                                    <span class="ac-title">{{ s.title }}</span>
                                </div>
                                <div
                                    style="display:flex;align-items:center;gap:8px;flex-shrink:0;"
                                >
                                    <span class="ac-time">{{ s.time }}</span>
                                    <span class="conf-badge"
                                        >{{ s.confidence }}%</span
                                    >
                                </div>
                            </div>

                            <div style="margin:8px 0 12px;">
                                <span class="ac-tag">
                                    <svg
                                        width="11"
                                        height="11"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                    >
                                        <circle cx="12" cy="12" r="10" />
                                        <line x1="12" y1="8" x2="12" y2="12" />
                                        <line
                                            x1="12"
                                            y1="16"
                                            x2="12.01"
                                            y2="16"
                                        />
                                    </svg>
                                    {{ s.tag }}
                                </span>
                            </div>

                            <!-- Reorder quantity box -->
                            <div
                                v-if="s.reorderQty !== undefined"
                                class="reorder-qty-box"
                            >
                                <div class="rqb-label">
                                    Recommended Reorder Qty
                                </div>
                                <div class="rqb-value">
                                    <svg
                                        width="16"
                                        height="16"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="#134F88"
                                        stroke-width="2"
                                    >
                                        <path
                                            d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"
                                        />
                                        <circle cx="12" cy="10" r="3" />
                                    </svg>
                                    <span
                                        v-if="editingId !== s.id"
                                        class="rqb-num"
                                        >{{ s.reorderQty }} units</span
                                    >
                                    <span
                                        v-else
                                        class="rqb-edit-wrap"
                                        @click.stop
                                    >
                                        <input
                                            type="number"
                                            class="qty-input"
                                            v-model.number="editQtyVal"
                                            min="1"
                                            @keyup.enter="confirmEdit(s.id)"
                                        />
                                        <span class="rqb-unit-lbl">units</span>
                                        <button
                                            class="qty-confirm"
                                            @click.stop="confirmEdit(s.id)"
                                        >
                                            <svg
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke-width="2.5"
                                            >
                                                <polyline
                                                    points="20 6 9 17 4 12"
                                                />
                                            </svg>
                                        </button>
                                        <button
                                            class="qty-cancel"
                                            @click.stop="cancelEdit"
                                        >
                                            <svg
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke-width="2.5"
                                            >
                                                <line
                                                    x1="18"
                                                    y1="6"
                                                    x2="6"
                                                    y2="18"
                                                />
                                                <line
                                                    x1="6"
                                                    y1="6"
                                                    x2="18"
                                                    y2="18"
                                                />
                                            </svg>
                                        </button>
                                    </span>
                                </div>
                                <div class="rqb-meta">
                                    <span
                                        >Covers {{ s.reorderDays }} days · Lead
                                        time {{ s.leadTime }}</span
                                    >
                                    <span
                                        class="rqb-cost"
                                        v-html="
                                            replaceSar(
                                                'Est. cost: ' + s.reorderCost
                                            )
                                        "
                                    ></span>
                                </div>
                            </div>

                            <!-- RFQ discount box -->
                            <div v-if="s.rfqDiscount" class="rfq-discount-box">
                                <div class="rfq-label">
                                    <svg
                                        width="13"
                                        height="13"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="#B45309"
                                        stroke-width="2"
                                    >
                                        <circle cx="12" cy="12" r="10" />
                                        <polyline points="12 6 12 12 16 14" />
                                    </svg>
                                    Expires in {{ s.rfqDiscount.expiresIn }}
                                </div>
                                <div class="rfq-discount-row">
                                    <div class="rfq-d-item">
                                        <div class="rfq-d-label">Current</div>
                                        <div class="rfq-d-val">
                                            {{ s.rfqDiscount.current }}
                                        </div>
                                    </div>
                                    <div class="rfq-arrow">→</div>
                                    <div class="rfq-d-item">
                                        <div class="rfq-d-label">Suggested</div>
                                        <div class="rfq-d-val suggested">
                                            {{ s.rfqDiscount.suggested }}
                                        </div>
                                    </div>
                                    <div class="rfq-d-item">
                                        <div class="rfq-d-label">Win prob</div>
                                        <div class="rfq-d-val win">
                                            {{ s.rfqDiscount.winProb }}
                                        </div>
                                    </div>
                                </div>
                                <div
                                    class="rfq-note"
                                    v-html="replaceSar(s.rfqDiscount.note)"
                                ></div>
                            </div>

                            <div class="ac-details">
                                <div
                                    v-for="row in s.details"
                                    :key="row.label"
                                    class="ac-row"
                                >
                                    <span class="ac-row-label">{{
                                        row.label
                                    }}</span>
                                    <span
                                        class="ac-row-val"
                                        v-html="replaceSar(row.value)"
                                    ></span>
                                </div>
                            </div>

                            <div
                                style="display:flex;gap:7px;flex-wrap:wrap;margin:12px 0 14px;"
                            >
                                <span
                                    v-for="c in s.chips"
                                    :key="c"
                                    class="ac-chip"
                                    v-html="replaceSar(c)"
                                ></span>
                            </div>

                            <div class="ac-actions" @click.stop>
                                <button
                                    class="ac-btn approve"
                                    @click="handleAction(s.id, 'approved')"
                                >
                                    <svg
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke-width="2.2"
                                    >
                                        <polyline points="20 6 9 17 4 12" />
                                    </svg>
                                    Approve
                                </button>
                                <button
                                    class="ac-btn edit"
                                    @click="startEdit(s)"
                                >
                                    <svg
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke-width="2"
                                    >
                                        <path
                                            d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"
                                        />
                                        <path
                                            d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"
                                        />
                                    </svg>
                                    Edit
                                </button>
                                <button
                                    class="ac-btn snooze"
                                    @click="handleAction(s.id, 'snoozed')"
                                >
                                    <svg
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke-width="2"
                                    >
                                        <circle cx="12" cy="12" r="10" />
                                        <polyline points="12 6 12 12 16 14" />
                                    </svg>
                                    Snooze
                                </button>
                                <button
                                    class="ac-btn dismiss"
                                    @click="handleAction(s.id, 'dismissed')"
                                >
                                    Dismiss
                                </button>
                            </div>
                        </div>
                    </transition-group>

                    <div
                        v-if="filteredSuggestions.length === 0"
                        class="ai-empty"
                    >
                        <svg
                            width="36"
                            height="36"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="var(--vh-text3)"
                            stroke-width="1.5"
                        >
                            <circle cx="12" cy="12" r="10" />
                            <polyline points="9 12 11 14 15 10" />
                        </svg>
                        <div
                            style="margin-top:10px;color:var(--vh-text2);font-weight:600;"
                        >
                            No suggestions match your filters
                        </div>
                        <div
                            style="font-size:12px;color:var(--vh-text3);margin-top:4px;"
                        >
                            Try adjusting the filter or module tab above.
                        </div>
                    </div>
                </div>

                <!-- Evidence panel -->
                <div class="ai-evidence" v-if="selected">
                    <div class="ev-title">Evidence</div>
                    <div class="ev-sub">{{ selected.evidence.subtitle }}</div>
                    <div class="ev-chart-header">
                        <span class="ev-chart-label">Sales (last 14 days)</span>
                        <span
                            class="ev-trend"
                            :class="selected.evidence.trendUp ? 'up' : 'dn'"
                        >
                            <svg
                                width="10"
                                height="10"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2.5"
                            >
                                <polyline
                                    :points="
                                        selected.evidence.trendUp
                                            ? '18 15 12 9 6 15'
                                            : '6 9 12 15 18 9'
                                    "
                                />
                            </svg>
                            {{ selected.evidence.trendLabel }}
                        </span>
                    </div>
                    <div class="ev-chart">
                        <svg
                            viewBox="0 0 240 70"
                            preserveAspectRatio="none"
                            style="width:100%;height:70px;"
                        >
                            <defs>
                                <linearGradient
                                    id="sparkGrad"
                                    x1="0"
                                    y1="0"
                                    x2="0"
                                    y2="1"
                                >
                                    <stop
                                        offset="0%"
                                        stop-color="#134F88"
                                        stop-opacity="0.18"
                                    />
                                    <stop
                                        offset="100%"
                                        stop-color="#134F88"
                                        stop-opacity="0.01"
                                    />
                                </linearGradient>
                            </defs>
                            <path
                                :d="selected.evidence.chartFill"
                                fill="url(#sparkGrad)"
                            />
                            <path
                                :d="selected.evidence.chartLine"
                                fill="none"
                                stroke="#134F88"
                                stroke-width="2.2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                            <circle
                                :cx="selected.evidence.chartEndX"
                                :cy="selected.evidence.chartEndY"
                                r="4"
                                fill="#134F88"
                            />
                        </svg>
                    </div>
                    <div class="ev-metrics">
                        <div
                            v-for="m in selected.evidence.metrics"
                            :key="m.label"
                            class="ev-metric-row"
                        >
                            <span class="ev-m-label">{{ m.label }}</span>
                            <span
                                class="ev-m-val"
                                v-html="replaceSar(m.value)"
                            ></span>
                        </div>
                    </div>
                    <div
                        v-if="selected.evidence.risks"
                        style="margin-top:18px;"
                    >
                        <div class="ev-section-title">Risk Breakdown</div>
                        <div class="ev-gauge-wrap">
                            <svg
                                viewBox="0 0 120 70"
                                style="width:120px;height:70px;"
                            >
                                <path
                                    d="M15 65 A55 55 0 0 1 105 65"
                                    fill="none"
                                    stroke="#F2F4FB"
                                    stroke-width="14"
                                    stroke-linecap="round"
                                />
                                <path
                                    d="M15 65 A55 55 0 0 1 105 65"
                                    fill="none"
                                    :stroke="selected.evidence.gaugeColor"
                                    stroke-width="14"
                                    stroke-linecap="round"
                                    :stroke-dasharray="
                                        `${selected.evidence.gaugeValue *
                                            1.72} 172`
                                    "
                                />
                                <text
                                    x="60"
                                    y="60"
                                    text-anchor="middle"
                                    font-size="18"
                                    font-weight="700"
                                    fill="var(--vh-text1)"
                                    font-family="'DM Mono', monospace"
                                >
                                    {{ selected.evidence.gaugeValue }}
                                </text>
                                <text
                                    x="60"
                                    y="70"
                                    text-anchor="middle"
                                    font-size="8"
                                    fill="var(--vh-text3)"
                                >
                                    risks
                                </text>
                            </svg>
                            <div class="ev-risk-legend">
                                <div
                                    v-for="r in selected.evidence.risks"
                                    :key="r.label"
                                    class="ev-risk-item"
                                >
                                    <span
                                        class="risk-dot"
                                        :style="{ background: r.color }"
                                    ></span>
                                    <span>{{ r.label }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="ai-evidence ev-placeholder" v-else>
                    <div style="text-align:center;padding:40px 0;">
                        <svg
                            width="32"
                            height="32"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="var(--vh-text3)"
                            stroke-width="1.5"
                        >
                            <circle cx="11" cy="11" r="8" />
                            <line x1="21" y1="21" x2="16.65" y2="16.65" />
                        </svg>
                        <div
                            style="margin-top:10px;font-size:13px;color:var(--vh-text3);"
                        >
                            Select a suggestion<br />to see evidence
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
function sparkLine(pts) {
    const xs = pts.map((_, i) => (i / (pts.length - 1)) * 220 + 10);
    const min = Math.min(...pts);
    const max = Math.max(...pts);
    const ys = pts.map(p => 60 - ((p - min) / (max - min + 0.001)) * 50);
    const line = xs
        .map(
            (x, i) =>
                `${i === 0 ? 'M' : 'L'}${x.toFixed(1)} ${ys[i].toFixed(1)}`
        )
        .join(' ');
    const fill =
        line + ` L${xs[xs.length - 1].toFixed(1)} 65 L${xs[0].toFixed(1)} 65 Z`;
    return {
        line,
        fill,
        endX: xs[xs.length - 1].toFixed(1),
        endY: ys[ys.length - 1].toFixed(1)
    };
}

const sp = {
    s1: sparkLine([8, 10, 9, 13, 15, 14, 18, 22, 20, 25, 28, 30, 35, 45]),
    s2: sparkLine([5, 6, 5, 7, 8, 6, 9, 10, 9, 11, 13, 15, 12, 16]),
    s3: sparkLine([20, 22, 21, 23, 24, 22, 25, 27, 26, 28, 30, 29, 31, 33]),
    s4: sparkLine([3, 4, 3, 5, 4, 6, 5, 7, 6, 8, 7, 9, 8, 10]),
    s5: sparkLine([15, 16, 14, 17, 16, 18, 17, 19, 18, 20, 21, 22, 20, 23]),
    s6: sparkLine([30, 28, 25, 22, 20, 18, 17, 15, 14, 12, 11, 10, 9, 8]),
    s7: sparkLine([10, 11, 10, 12, 11, 13, 12, 14, 13, 15, 14, 16, 15, 17])
};

export default {
    name: 'VendorHubAiSuggestions',
    layout: 'vendor-hub',
    head() {
        return { title: 'AI Suggestions — Vendor Hub' };
    },
    data() {
        return {
            sortBy: 'urgency',
            activeModule: 'all',
            activePriority: 'all',
            activeType: 'all',
            selectedId: 1,
            toastMsg: '',
            editingId: null,
            editQtyVal: 0,
            activeIssueStatus: 'all',
            activeIssueSeverity: 'all',
            selectedIssueId: 1,

            priorityFilters: [
                { key: 'all', label: 'All' },
                { key: 'critical', label: 'Critical', dot: '#CF1020' },
                { key: 'high', label: 'High', dot: '#F59E0B' },
                { key: 'medium', label: 'Medium', dot: '#3B82F6' }
            ],
            typeFilters: [
                { key: 'all', label: 'All' },
                { key: 'reorder', label: 'Reorder' },
                { key: 'bundle', label: 'Bundle' },
                { key: 'rfq', label: 'RFQ' },
                { key: 'training', label: 'Training' }
            ],
            issueStatusFilters: [
                { key: 'all', label: 'All' },
                { key: 'open', label: 'Open', dot: '#CF1020' },
                { key: 'in_progress', label: 'In Progress', dot: '#F59E0B' },
                { key: 'escalated', label: 'Escalated', dot: '#7C3AED' }
            ],
            issueSeverityFilters: [
                { key: 'all', label: 'All' },
                { key: 'critical', label: 'Critical', dot: '#CF1020' },
                { key: 'high', label: 'High', dot: '#F59E0B' },
                { key: 'medium', label: 'Medium', dot: '#3B82F6' }
            ],

            allSuggestions: [
                {
                    id: 1,
                    priority: 'critical',
                    module: 'inventory',
                    type: 'reorder',
                    title: 'Reorder SKU #123485',
                    time: '2 min ago',
                    confidence: 94,
                    tag: 'Stockout in 18h',
                    status: 'pending',
                    reorderQty: 150,
                    reorderDays: 30,
                    leadTime: '3 days',
                    reorderCost: 'SAR 36,000',
                    details: [
                        {
                            label: 'Velocity',
                            value: '45 sold / 3 days (3× normal)'
                        },
                        { label: 'On-hand', value: '12 units' },
                        {
                            label: 'Stockout',
                            value: 'In 18 hours (lead time 3 days)'
                        }
                    ],
                    chips: ['Impact: SAR 12,400', 'AI', 'Customer: Acme Corp'],
                    evidence: {
                        subtitle: 'Signal rising, risk imminent',
                        trendUp: true,
                        trendLabel: '3×',
                        chartLine: sp.s1.line,
                        chartFill: sp.s1.fill,
                        chartEndX: sp.s1.endX,
                        chartEndY: sp.s1.endY,
                        metrics: [
                            { label: 'On-hand', value: '12 units' },
                            { label: 'Daily usage', value: '15 units/day' },
                            { label: 'Lead time', value: '3 days' },
                            { label: 'Unit cost', value: 'SAR 240' },
                            { label: 'Supplier', value: 'Al-Marai Co.' },
                            { label: 'Confidence', value: '92%' }
                        ],
                        gaugeValue: 100,
                        gaugeColor: '#CF1020',
                        risks: [
                            { label: 'Stockout (68%)', color: '#CF1020' },
                            { label: 'Delay (22%)', color: '#F59E0B' }
                        ]
                    }
                },
                {
                    id: 2,
                    priority: 'critical',
                    module: 'fulfillments',
                    type: 'reorder',
                    title: 'Expedite Shipment #TRK-4421',
                    time: '1 min ago',
                    confidence: 96,
                    tag: 'Delivery 6h behind SLA',
                    status: 'pending',
                    details: [
                        { label: 'Current ETA', value: 'Tomorrow 14:00' },
                        { label: 'SLA deadline', value: 'Today 18:00' },
                        { label: 'Customer', value: 'Saudi Aramco' }
                    ],
                    chips: ['SLA risk', 'Logistics', 'SAR 38,000'],
                    evidence: {
                        subtitle: 'Delay accelerating',
                        trendUp: false,
                        trendLabel: '-6h',
                        chartLine: sp.s2.line,
                        chartFill: sp.s2.fill,
                        chartEndX: sp.s2.endX,
                        chartEndY: sp.s2.endY,
                        metrics: [
                            { label: 'SLA breach risk', value: '96%' },
                            { label: 'Penalty clause', value: 'SAR 5,000' },
                            { label: 'Distance remaining', value: '87 km' },
                            { label: 'Carrier', value: 'SMSA Express' },
                            { label: 'Customer tier', value: 'Platinum' },
                            { label: 'Confidence', value: '96%' }
                        ],
                        gaugeValue: 86,
                        gaugeColor: '#F59E0B',
                        risks: [
                            { label: 'SLA breach (72%)', color: '#CF1020' },
                            { label: 'Penalty (14%)', color: '#F59E0B' }
                        ]
                    }
                },
                {
                    id: 3,
                    priority: 'high',
                    module: 'inventory',
                    type: 'bundle',
                    title: 'Bundle SKU #A-8821 + #B-3302',
                    time: '5 min ago',
                    confidence: 87,
                    tag: 'Cross-sell opportunity',
                    status: 'pending',
                    details: [
                        { label: 'Co-purchase rate', value: '68% of orders' },
                        { label: 'Avg uplift', value: '+SAR 320 per order' },
                        { label: 'Target segment', value: 'B2B Retailers' }
                    ],
                    chips: ['Bundle', 'Revenue', 'SAR 9,600/mo est.'],
                    evidence: {
                        subtitle: 'Strong co-purchase signal',
                        trendUp: true,
                        trendLabel: '+68%',
                        chartLine: sp.s3.line,
                        chartFill: sp.s3.fill,
                        chartEndX: sp.s3.endX,
                        chartEndY: sp.s3.endY,
                        metrics: [
                            { label: 'Co-purchase rate', value: '68%' },
                            { label: 'Avg order uplift', value: 'SAR 320' },
                            { label: 'Target customers', value: '14' },
                            { label: 'Stock available', value: 'Yes' },
                            { label: 'Margin impact', value: '+4.2%' },
                            { label: 'Confidence', value: '87%' }
                        ],
                        gaugeValue: 62,
                        gaugeColor: '#11E3AB',
                        risks: [
                            { label: 'Low uptake (18%)', color: '#F59E0B' },
                            { label: 'Stock gap (12%)', color: '#3B82F6' }
                        ]
                    }
                },
                {
                    id: 4,
                    priority: 'critical',
                    module: 'sales',
                    type: 'rfq',
                    title: 'RFQ #RFQ-7712 — Al-Faris Group',
                    time: '3 min ago',
                    confidence: 91,
                    tag: 'Expiring in 4 hours',
                    status: 'pending',
                    rfqDiscount: {
                        expiresIn: '4 hours',
                        current: '5%',
                        suggested: '12%',
                        winProb: '↑ 78%',
                        note:
                            'Customer has 2 competing quotes. A 12% discount matches their ceiling and keeps margin above target.'
                    },
                    details: [
                        { label: 'Quote value', value: 'SAR 48,000' },
                        { label: 'Customer', value: 'Al-Faris Group' },
                        { label: 'Last contact', value: 'Today 09:15' },
                        { label: 'Competing quotes', value: '2 identified' }
                    ],
                    chips: ['RFQ expiry', 'SAR 48,000', 'Platinum customer'],
                    evidence: {
                        subtitle: 'Win probability drops after expiry',
                        trendUp: false,
                        trendLabel: '-4h',
                        chartLine: sp.s6.line,
                        chartFill: sp.s6.fill,
                        chartEndX: sp.s6.endX,
                        chartEndY: sp.s6.endY,
                        metrics: [
                            { label: 'Quote value', value: 'SAR 48,000' },
                            { label: 'Margin at 12%', value: '31.4%' },
                            { label: 'Win prob now', value: '42%' },
                            { label: 'Win prob +12%', value: '78%' },
                            { label: 'Customer LTV', value: 'SAR 210,000' },
                            { label: 'Confidence', value: '91%' }
                        ],
                        gaugeValue: 78,
                        gaugeColor: '#134F88',
                        risks: [
                            { label: 'Loss risk (58%)', color: '#CF1020' },
                            { label: 'Margin squeeze (20%)', color: '#F59E0B' }
                        ]
                    }
                },
                {
                    id: 5,
                    priority: 'high',
                    module: 'sales',
                    type: 'rfq',
                    title: 'RFQ #RFQ-8830 — Saudi Pharma Co.',
                    time: '11 min ago',
                    confidence: 83,
                    tag: 'Expiring tomorrow 18:00',
                    status: 'pending',
                    rfqDiscount: {
                        expiresIn: '~30 hours',
                        current: '8%',
                        suggested: '15%',
                        winProb: '↑ 65%',
                        note:
                            'Pharma segment win rate jumps from 29% to 65% above 14% discount historically.'
                    },
                    details: [
                        { label: 'Quote value', value: 'SAR 31,500' },
                        { label: 'Customer', value: 'Saudi Pharma Co.' },
                        { label: 'Last contact', value: 'Yesterday' },
                        { label: 'Deal stage', value: 'Negotiation' }
                    ],
                    chips: ['RFQ expiry', 'SAR 31,500', 'Healthcare'],
                    evidence: {
                        subtitle: 'Discount sensitivity high in segment',
                        trendUp: false,
                        trendLabel: '-30h',
                        chartLine: sp.s7.line,
                        chartFill: sp.s7.fill,
                        chartEndX: sp.s7.endX,
                        chartEndY: sp.s7.endY,
                        metrics: [
                            { label: 'Quote value', value: 'SAR 31,500' },
                            { label: 'Margin at 15%', value: '28.2%' },
                            { label: 'Win prob now', value: '29%' },
                            { label: 'Win prob +15%', value: '65%' },
                            { label: 'Segment avg disc.', value: '13.8%' },
                            { label: 'Confidence', value: '83%' }
                        ],
                        gaugeValue: 60,
                        gaugeColor: '#F59E0B',
                        risks: [
                            { label: 'Loss risk (71%)', color: '#CF1020' },
                            { label: 'Margin risk (18%)', color: '#F59E0B' }
                        ]
                    }
                },
                {
                    id: 6,
                    priority: 'medium',
                    module: 'sales',
                    type: 'training',
                    title: 'Sales Training: Product #PRD-991',
                    time: '12 min ago',
                    confidence: 78,
                    tag: 'Low conversion on demo calls',
                    status: 'pending',
                    details: [
                        { label: 'Conversion rate', value: '11% (avg 34%)' },
                        { label: 'Calls reviewed', value: '18 last 30 days' },
                        {
                            label: 'Top gap',
                            value: 'Pricing objection handling'
                        }
                    ],
                    chips: ['Training', 'Sales team', '3 reps affected'],
                    evidence: {
                        subtitle: 'Conversion below benchmark',
                        trendUp: false,
                        trendLabel: '-23pt',
                        chartLine: sp.s4.line,
                        chartFill: sp.s4.fill,
                        chartEndX: sp.s4.endX,
                        chartEndY: sp.s4.endY,
                        metrics: [
                            { label: 'Conversion rate', value: '11%' },
                            { label: 'Benchmark', value: '34%' },
                            { label: 'Calls reviewed', value: '18' },
                            { label: 'Reps affected', value: '3' },
                            { label: 'Avg deal size', value: 'SAR 4,200' },
                            { label: 'Confidence', value: '78%' }
                        ],
                        gaugeValue: 45,
                        gaugeColor: '#3B82F6',
                        risks: [
                            { label: 'Revenue miss (55%)', color: '#CF1020' },
                            { label: 'Churn risk (20%)', color: '#F59E0B' }
                        ]
                    }
                },
                {
                    id: 7,
                    priority: 'medium',
                    module: 'sales',
                    type: 'rfq',
                    title: 'Follow Up: Quote #QT-2241',
                    time: '18 min ago',
                    confidence: 81,
                    tag: 'Quote expiring in 2 days',
                    status: 'pending',
                    details: [
                        { label: 'Quote value', value: 'SAR 22,500' },
                        { label: 'Customer', value: 'Al-Faris Group' },
                        { label: 'Last contact', value: '5 days ago' }
                    ],
                    chips: ['Quote follow-up', 'SAR 22,500', 'Al-Faris Group'],
                    evidence: {
                        subtitle: 'High-value quote at risk',
                        trendUp: false,
                        trendLabel: '-2d',
                        chartLine: sp.s5.line,
                        chartFill: sp.s5.fill,
                        chartEndX: sp.s5.endX,
                        chartEndY: sp.s5.endY,
                        metrics: [
                            { label: 'Quote value', value: 'SAR 22,500' },
                            { label: 'Days to expiry', value: '2' },
                            { label: 'Win probability', value: '61%' },
                            { label: 'Customer tier', value: 'Gold' },
                            { label: 'Last contact', value: '5 days ago' },
                            { label: 'Confidence', value: '81%' }
                        ],
                        gaugeValue: 55,
                        gaugeColor: '#F59E0B',
                        risks: [
                            { label: 'Loss risk (45%)', color: '#CF1020' },
                            { label: 'Delay (30%)', color: '#F59E0B' }
                        ]
                    }
                }
            ],

            customerIssues: [
                {
                    id: 1,
                    severity: 'critical',
                    status: 'open',
                    slaBreach: true,
                    title: 'Incorrect invoice charged — double billing',
                    customer: 'Saudi Aramco',
                    ticket: '#TKT-4421',
                    time: '38 min ago',
                    description:
                        'Customer was charged twice for order #SO-9921 totalling SAR 92,000. Finance team confirmed the duplicate. Urgent reversal required.',
                    details: [
                        { label: 'Invoice ref', value: 'INV-9921 / INV-9945' },
                        { label: 'Amount at stake', value: 'SAR 92,000' },
                        { label: 'Assigned to', value: 'Unassigned' },
                        { label: 'SLA deadline', value: 'Breached (was 2h)' }
                    ],
                    tags: [
                        'Billing error',
                        'Double charge',
                        'SAR 92,000',
                        'Platinum'
                    ],
                    timeline: [
                        {
                            event: 'Issue raised by customer',
                            time: '38 min ago',
                            type: 'open'
                        },
                        {
                            event: 'Ticket created automatically',
                            time: '38 min ago',
                            type: 'info'
                        },
                        {
                            event: 'SLA deadline passed (2h)',
                            time: '8 min ago',
                            type: 'breach'
                        }
                    ],
                    impact: [
                        {
                            label: 'Financial exposure',
                            value: 'SAR 92,000',
                            color: '#CF1020'
                        },
                        { label: 'Customer tier', value: 'Platinum' },
                        {
                            label: 'Churn risk',
                            value: 'High',
                            color: '#CF1020'
                        },
                        { label: 'Relationship age', value: '4 years' }
                    ],
                    resolution:
                        'Issue a credit note for INV-9945 immediately. Notify the customer within 30 min. Escalate to Finance Manager for approval.'
                },
                {
                    id: 2,
                    severity: 'critical',
                    status: 'escalated',
                    slaBreach: true,
                    title: 'Shipment #TRK-3302 lost in transit',
                    customer: 'Al-Rajhi Trading',
                    ticket: '#TKT-4418',
                    time: '2 hours ago',
                    description:
                        'Shipment of 80 units of SKU #PRD-441 has not been delivered. Last GPS ping was 14 hours ago near Dammam hub. Customer demanding immediate replacement.',
                    details: [
                        { label: 'Shipment value', value: 'SAR 28,500' },
                        { label: 'Units', value: '80 × SKU #PRD-441' },
                        { label: 'Carrier', value: 'SMSA Express' },
                        { label: 'Last GPS', value: '14h ago, Dammam hub' }
                    ],
                    tags: [
                        'Lost shipment',
                        'Replacement needed',
                        'SAR 28,500',
                        'Gold'
                    ],
                    timeline: [
                        {
                            event: 'Delivery missed (expected 10:00)',
                            time: '6 hours ago',
                            type: 'breach'
                        },
                        {
                            event: 'Customer raised complaint',
                            time: '2 hours ago',
                            type: 'open'
                        },
                        {
                            event: 'Escalated to Logistics Manager',
                            time: '90 min ago',
                            type: 'escalate'
                        },
                        {
                            event: 'Carrier contacted, investigating',
                            time: '45 min ago',
                            type: 'info'
                        }
                    ],
                    impact: [
                        {
                            label: 'Shipment value',
                            value: 'SAR 28,500',
                            color: '#B45309'
                        },
                        { label: 'Replacement cost', value: 'SAR 28,500' },
                        { label: 'Customer tier', value: 'Gold' },
                        {
                            label: 'SLA breach penalty',
                            value: 'SAR 3,000',
                            color: '#CF1020'
                        }
                    ],
                    resolution:
                        'Arrange immediate replacement shipment from nearest warehouse. File claim with SMSA. Offer 15% discount on next order as goodwill.'
                },
                {
                    id: 3,
                    severity: 'high',
                    status: 'in_progress',
                    slaBreach: false,
                    title: 'Product quality complaint — batch #B-2209',
                    customer: 'Panda Retail Co.',
                    ticket: '#TKT-4409',
                    time: '4 hours ago',
                    description:
                        'Customer reports 35 units from batch #B-2209 arrived damaged (packaging crushed). Requesting full return and refund of SAR 14,700.',
                    details: [
                        { label: 'Damaged units', value: '35 / 120 ordered' },
                        { label: 'Refund requested', value: 'SAR 14,700' },
                        { label: 'Batch', value: '#B-2209' },
                        { label: 'Assigned to', value: 'Rania Al-Otaibi' }
                    ],
                    tags: [
                        'Quality issue',
                        'Return request',
                        'SAR 14,700',
                        'Retail'
                    ],
                    timeline: [
                        {
                            event: 'Quality complaint received',
                            time: '4 hours ago',
                            type: 'open'
                        },
                        {
                            event: 'QC team notified',
                            time: '3.5 hours ago',
                            type: 'info'
                        },
                        {
                            event: 'Assigned to Rania Al-Otaibi',
                            time: '3 hours ago',
                            type: 'info'
                        },
                        {
                            event: 'Return label issued',
                            time: '1 hour ago',
                            type: 'info'
                        }
                    ],
                    impact: [
                        {
                            label: 'Refund exposure',
                            value: 'SAR 14,700',
                            color: '#B45309'
                        },
                        { label: 'Batch at risk', value: '120 units' },
                        { label: 'Customer tier', value: 'Silver' },
                        {
                            label: 'Repeat issue',
                            value: '2nd time (90 days)',
                            color: '#B45309'
                        }
                    ],
                    resolution:
                        'Approve partial refund for 35 damaged units. Quarantine remaining batch #B-2209 for QC inspection. Notify warehouse manager.'
                },
                {
                    id: 4,
                    severity: 'medium',
                    status: 'open',
                    slaBreach: false,
                    title: 'Wrong items delivered — PO #PO-5581',
                    customer: 'Nahdi Medical',
                    ticket: '#TKT-4401',
                    time: '6 hours ago',
                    description:
                        'Customer received SKU #MED-221 instead of ordered SKU #MED-229. Requesting correct items urgently as it affects their store operations.',
                    details: [
                        { label: 'Ordered SKU', value: '#MED-229 (50 units)' },
                        { label: 'Received SKU', value: '#MED-221 (50 units)' },
                        { label: 'Urgency', value: 'Operations affected' },
                        { label: 'Assigned to', value: 'Unassigned' }
                    ],
                    tags: ['Wrong delivery', 'Urgent swap', 'Healthcare'],
                    timeline: [
                        {
                            event: 'Customer reported wrong items',
                            time: '6 hours ago',
                            type: 'open'
                        },
                        {
                            event: 'Warehouse pick error confirmed',
                            time: '5 hours ago',
                            type: 'info'
                        },
                        {
                            event: 'Awaiting assignment',
                            time: 'now',
                            type: 'info'
                        }
                    ],
                    impact: [
                        {
                            label: 'Correct stock available',
                            value: 'Yes (Riyadh WH)'
                        },
                        { label: 'Swap cost', value: 'SAR 800 (delivery)' },
                        { label: 'Customer tier', value: 'Gold' },
                        {
                            label: 'Operations impact',
                            value: 'High',
                            color: '#B45309'
                        }
                    ],
                    resolution:
                        'Dispatch correct SKU #MED-229 via same-day courier from Riyadh WH. Arrange return pickup for wrong items. Investigate pick error root cause.'
                }
            ]
        };
    },
    computed: {
        moduleTabs() {
            return [
                {
                    key: 'all',
                    label: 'All Modules',
                    count: this.allSuggestions.filter(
                        s => s.status === 'pending'
                    ).length,
                    iconSvg:
                        '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>'
                },
                {
                    key: 'inventory',
                    label: 'Inventory',
                    count: this.allSuggestions.filter(
                        s => s.module === 'inventory' && s.status === 'pending'
                    ).length,
                    iconSvg:
                        '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 00-1-1.73l-7-4a2 2 0 00-2 0l-7 4A2 2 0 003 8v8a2 2 0 001 1.73l7 4a2 2 0 002 0l7-4A2 2 0 0021 16z"/></svg>'
                },
                {
                    key: 'fulfillments',
                    label: 'Fulfillments',
                    count: this.allSuggestions.filter(
                        s =>
                            s.module === 'fulfillments' &&
                            s.status === 'pending'
                    ).length,
                    iconSvg:
                        '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 7h18"/><path d="M6 7v14a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V7"/></svg>'
                },
                {
                    key: 'sales',
                    label: 'Sales',
                    count: this.allSuggestions.filter(
                        s => s.module === 'sales' && s.status === 'pending'
                    ).length,
                    iconSvg:
                        '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg>'
                },
                {
                    key: 'issues',
                    label: 'Customer Issues',
                    count: this.customerIssues.filter(
                        i => i.status !== 'resolved'
                    ).length,
                    iconSvg:
                        '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>'
                }
            ];
        },
        issueStats() {
            return [
                {
                    label: 'Total Open',
                    val: this.customerIssues.filter(
                        i => i.status !== 'resolved'
                    ).length,
                    color: 'var(--vh-text1)'
                },
                {
                    label: 'SLA Breached',
                    val: this.customerIssues.filter(i => i.slaBreach).length,
                    color: '#CF1020'
                },
                {
                    label: 'Escalated',
                    val: this.customerIssues.filter(
                        i => i.status === 'escalated'
                    ).length,
                    color: '#7C3AED'
                },
                {
                    label: 'In Progress',
                    val: this.customerIssues.filter(
                        i => i.status === 'in_progress'
                    ).length,
                    color: '#F59E0B'
                }
            ];
        },
        filteredIssues() {
            return this.customerIssues.filter(i => {
                if (i.status === 'resolved') return false;
                if (
                    this.activeIssueStatus !== 'all' &&
                    i.status !== this.activeIssueStatus
                )
                    return false;
                if (
                    this.activeIssueSeverity !== 'all' &&
                    i.severity !== this.activeIssueSeverity
                )
                    return false;
                return true;
            });
        },
        selectedIssue() {
            return (
                this.customerIssues.find(i => i.id === this.selectedIssueId) ||
                null
            );
        },
        filteredSuggestions() {
            return this.allSuggestions.filter(s => {
                if (s.status !== 'pending') return false;
                if (
                    this.activeModule !== 'all' &&
                    s.module !== this.activeModule
                )
                    return false;
                if (
                    this.activePriority !== 'all' &&
                    s.priority !== this.activePriority
                )
                    return false;
                if (this.activeType !== 'all' && s.type !== this.activeType)
                    return false;
                return true;
            });
        },
        selected() {
            return (
                this.allSuggestions.find(s => s.id === this.selectedId) || null
            );
        }
    },
    methods: {
        replaceSar(val) {
            if (typeof val !== 'string') return String(val);
            const icon =
                '<img src="/images/icons/Saudi_Riyal_Symbol-2.svg" alt="SAR" class="currency-icon" style="width:14px;height:14px;margin-right:4px;vertical-align:middle;display:inline-block;" />';
            return val.replace(/SAR /g, icon);
        },
        issueStatusLabel(s) {
            return (
                {
                    open: 'Open',
                    in_progress: 'In Progress',
                    escalated: 'Escalated'
                }[s] || s
            );
        },
        toast(msg) {
            this.toastMsg = msg;
            setTimeout(() => {
                this.toastMsg = '';
            }, 3000);
        },
        startEdit(s) {
            this.selectedId = s.id;
            if (s.reorderQty !== undefined) {
                this.editingId = s.id;
                this.editQtyVal = s.reorderQty;
            } else {
                this.toast('Opening edit for: ' + s.title);
            }
        },
        confirmEdit(id) {
            const s = this.allSuggestions.find(x => x.id === id);
            if (s && this.editQtyVal > 0) {
                s.reorderQty = this.editQtyVal;
                s.reorderCost =
                    'SAR ' + (this.editQtyVal * 240).toLocaleString();
                this.toast(
                    'Reorder qty updated to ' + this.editQtyVal + ' units'
                );
            }
            this.editingId = null;
        },
        cancelEdit() {
            this.editingId = null;
        },
        handleAction(id, action) {
            const s = this.allSuggestions.find(x => x.id === id);
            if (!s) return;
            s.status = action;
            this.toast(
                {
                    approved: 'Suggestion approved!',
                    dismissed: 'Suggestion dismissed.',
                    snoozed: 'Snoozed for 24 hours.'
                }[action]
            );
            setTimeout(() => {
                const remaining = this.filteredSuggestions;
                this.selectedId = remaining.length > 0 ? remaining[0].id : null;
            }, 100);
        },
        applyAll() {
            const count = this.filteredSuggestions.length;
            this.filteredSuggestions.forEach(s => {
                s.status = 'approved';
            });
            this.toast(count + ' suggestions applied successfully');
        },
        resolveIssue(id) {
            const i = this.customerIssues.find(x => x.id === id);
            if (i) {
                i.status = 'resolved';
                this.toast('Issue resolved successfully.');
            }
        },
        assignIssue() {
            this.toast('Opening assignment dialog…');
        },
        escalateIssue(id) {
            const i = this.customerIssues.find(x => x.id === id);
            if (i) {
                i.status = 'escalated';
                i.slaBreach = true;
                this.toast('Issue escalated to manager.');
            }
        },
        dismissIssue(id) {
            const i = this.customerIssues.find(x => x.id === id);
            if (i) {
                i.status = 'resolved';
                this.toast('Issue dismissed.');
            }
        }
    }
};
</script>

<style lang="scss" scoped>
.db-breadcrumb {
    font-size: 12px;
    color: var(--vh-text3);
    margin-bottom: 4px;
    display: flex;
    align-items: center;
    gap: 4px;
}
.db-sep {
    opacity: 0.5;
}

/* Sort select */
.ai-sel {
    height: 36px;
    border: 1px solid var(--vh-border);
    border-radius: 9px;
    background: var(--vh-card);
    color: var(--vh-text2);
    font-size: 13px;
    font-weight: 500;
    padding: 0 12px;
    outline: none;
    cursor: pointer;
}

/* Toast */
.ai-toast {
    display: flex;
    align-items: center;
    gap: 10px;
    background: #f0fbf6;
    border: 1px solid #b7edd6;
    border-radius: 10px;
    padding: 11px 16px;
    font-size: 13px;
    color: #0aa96a;
    font-weight: 600;
    margin-bottom: 16px;
}
.toast-close {
    margin-inline-start: auto;
    background: none;
    border: none;
    font-size: 16px;
    color: #0aa96a;
    cursor: pointer;
}
.toast-enter-active,
.toast-leave-active {
    transition: all 0.3s;
}
.toast-enter,
.toast-leave-to {
    opacity: 0;
    transform: translateY(-8px);
}

/* Module tabs */
.ai-tabs {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
    margin-bottom: 14px;
}
.ai-tab {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 8px 14px;
    border-radius: 10px;
    border: 1px solid var(--vh-border);
    background: var(--vh-card);
    font-size: 13px;
    font-weight: 500;
    color: var(--vh-text2);
    cursor: pointer;
    transition: all 0.18s;

    &:hover {
        background: #f2f4fb;
        color: var(--vh-text1);
    }
    &.active {
        background: rgba(19, 79, 136, 0.08);
        color: #134f88;
        border-color: rgba(19, 79, 136, 0.25);
        font-weight: 700;
    }
}
.tab-icon {
    display: flex;
    align-items: center;
}
.tab-badge {
    background: #f2f4fb;
    color: var(--vh-text2);
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    padding: 1px 7px;
}
.tab-badge-active {
    background: #134f88;
    color: #fff;
}

/* Filters */
.ai-filters {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    background: var(--vh-card);
    border: 1px solid var(--vh-border);
    border-radius: 12px;
    padding: 12px 16px;
    margin-bottom: 16px;
}
.issues-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    background: var(--vh-card);
    border: 1px solid var(--vh-border);
    border-radius: 12px;
    padding: 12px 16px;
    margin-bottom: 14px;
}
.filter-pill {
    padding: 5px 13px;
    border-radius: 20px;
    border: 1px solid var(--vh-border);
    background: var(--vh-card);
    font-size: 12px;
    font-weight: 500;
    color: var(--vh-text2);
    cursor: pointer;
    transition: all 0.15s;
    display: flex;
    align-items: center;
    gap: 5px;

    &:hover {
        background: #f2f4fb;
    }
    &.active {
        background: rgba(19, 79, 136, 0.08);
        border-color: rgba(19, 79, 136, 0.25);
        color: #134f88;
        font-weight: 700;
    }
}
.fp-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    flex-shrink: 0;
}

/* Issues summary */
.issues-summary {
    display: flex;
    gap: 16px;
    flex-wrap: wrap;
    background: var(--vh-card);
    border: 1px solid var(--vh-border);
    border-radius: 12px;
    padding: 14px 20px;
    margin-bottom: 14px;
}
.iss-stat {
    display: flex;
    flex-direction: column;
    align-items: center;
    min-width: 72px;
}
.iss-stat-val {
    font-family: 'DM Mono', 'Courier New', monospace;
    font-size: 22px;
    font-weight: 700;
    line-height: 1;
}
.iss-stat-lbl {
    font-size: 11px;
    color: var(--vh-text3);
    font-weight: 500;
    margin-top: 3px;
    text-align: center;
}

/* Layout */
.ai-layout {
    display: grid;
    grid-template-columns: 1fr 300px;
    gap: 16px;
    align-items: start;

    @media (max-width: 900px) {
        grid-template-columns: 1fr;
    }
}

/* Cards */
.ai-cards {
    display: flex;
    flex-direction: column;
    gap: 12px;
}
.ai-card {
    background: var(--vh-card);
    border: 1px solid var(--vh-border);
    border-radius: 14px;
    padding: 18px 20px;
    box-shadow: var(--vh-shadow-sm);
    cursor: pointer;
    transition: all 0.2s;

    &:hover {
        box-shadow: var(--vh-shadow-md);
        transform: translateY(-1px);
    }
    &.selected {
        border-color: rgba(19, 79, 136, 0.4);
        box-shadow: 0 0 0 3px rgba(19, 79, 136, 0.1),
            0 4px 16px rgba(0, 0, 0, 0.08);
    }
}

.ac-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 2px;
}

.priority-badge {
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 11.5px;
    font-weight: 700;
    text-transform: capitalize;

    &.critical {
        background: #fee8ea;
        color: #cf1020;
    }
    &.high {
        background: #fef3c7;
        color: #b45309;
    }
    &.medium {
        background: #eff6ff;
        color: #1d4ed8;
    }
}

.issue-status-badge {
    padding: 3px 9px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;

    &.open {
        background: #fee8ea;
        color: #cf1020;
    }
    &.in_progress {
        background: #fef3c7;
        color: #b45309;
    }
    &.escalated {
        background: #f3e8ff;
        color: #7c3aed;
    }
}

.sla-badge {
    padding: 3px 9px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;

    &.breach {
        background: #fee8ea;
        color: #cf1020;
    }
    &.ok {
        background: #ecfdf5;
        color: #0aa96a;
    }
}

.ac-title {
    font-size: 15px;
    font-weight: 700;
    color: var(--vh-text1);
}
.ac-time {
    font-size: 11.5px;
    color: var(--vh-text3);
}
.conf-badge {
    background: #f2f4fb;
    color: var(--vh-text2);
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
    padding: 3px 10px;
    border: 1px solid var(--vh-border);
}
.ac-tag {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    background: #f7f9fc;
    border: 1px solid var(--vh-border);
    border-radius: 20px;
    padding: 4px 11px;
    font-size: 12px;
    color: var(--vh-text2);
    font-weight: 500;
}
.issue-desc {
    font-size: 13px;
    color: var(--vh-text2);
    line-height: 1.5;
    margin: 8px 0 10px;
}

.ac-details {
    border-top: 1px solid var(--vh-border);
    padding-top: 10px;
}
.ac-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 7px 0;
    border-bottom: 1px solid #f2f4fb;
    font-size: 13px;

    &:last-child {
        border-bottom: none;
    }
}
.ac-row-label {
    color: var(--vh-text3);
    font-weight: 500;
}
.ac-row-val {
    color: var(--vh-text1);
    font-weight: 600;
    text-align: end;
}
.ac-chip {
    background: #f7f9fc;
    border: 1px solid var(--vh-border);
    border-radius: 8px;
    padding: 4px 11px;
    font-size: 12px;
    color: var(--vh-text2);
    font-weight: 500;
}

/* Card actions */
.ac-actions {
    display: flex;
    align-items: center;
    gap: 8px;
    border-top: 1px solid var(--vh-border);
    padding-top: 14px;
    flex-wrap: wrap;
}
.ac-btn {
    display: flex;
    align-items: center;
    gap: 5px;
    padding: 7px 15px;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.17s;
    border: 1px solid var(--vh-border);
    background: var(--vh-card);
    color: var(--vh-text2);

    svg {
        width: 13px;
        height: 13px;
        stroke: currentColor;
    }
    &:hover {
        background: #f2f4fb;
        transform: translateY(-1px);
    }

    &.approve {
        background: linear-gradient(135deg, #134f88, #1a6bad);
        color: #fff;
        border-color: transparent;
        box-shadow: 0 2px 8px rgba(19, 79, 136, 0.25);
        &:hover {
            filter: brightness(1.08);
            box-shadow: 0 4px 14px rgba(19, 79, 136, 0.3);
        }
    }
    &.edit {
        color: #134f88;
        border-color: rgba(19, 79, 136, 0.2);
        background: rgba(19, 79, 136, 0.08);
    }
    &.snooze {
        color: #b45309;
        border-color: rgba(180, 83, 9, 0.2);
        background: #fffbeb;
    }
    &.dismiss {
        margin-inline-start: auto;
        background: none;
        border: none;
        color: var(--vh-text3);
        font-weight: 600;
        padding: 7px 4px;
        &:hover {
            color: #cf1020;
            background: none;
            transform: none;
        }
    }
}

/* Reorder qty box */
.reorder-qty-box {
    background: linear-gradient(135deg, #ebf4ff, #f0f7ff);
    border: 1.5px solid rgba(19, 79, 136, 0.2);
    border-radius: 12px;
    padding: 14px 16px;
    margin-bottom: 14px;
}
.rqb-label {
    font-size: 11px;
    font-weight: 700;
    color: #134f88;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-bottom: 6px;
}
.rqb-value {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 6px;
}
.rqb-num {
    font-family: 'DM Mono', monospace;
    font-size: 26px;
    font-weight: 700;
    color: #134f88;
    letter-spacing: -0.03em;
}
.rqb-meta {
    display: flex;
    justify-content: space-between;
    font-size: 11.5px;
    color: var(--vh-text3);
    flex-wrap: wrap;
    gap: 4px;
}
.rqb-cost {
    font-weight: 700;
    color: var(--vh-text2);
}
.rqb-edit-wrap {
    display: flex;
    align-items: center;
    gap: 6px;
}
.qty-input {
    width: 90px;
    height: 36px;
    border-radius: 8px;
    border: 2px solid rgba(19, 79, 136, 0.4);
    background: #fff;
    padding: 0 10px;
    font-family: 'DM Mono', monospace;
    font-size: 18px;
    font-weight: 700;
    color: #134f88;
    outline: none;
    text-align: center;

    &:focus {
        border-color: #134f88;
        box-shadow: 0 0 0 3px rgba(19, 79, 136, 0.1);
    }
}
.rqb-unit-lbl {
    font-size: 13px;
    color: var(--vh-text3);
    font-weight: 600;
}
.qty-confirm {
    width: 30px;
    height: 30px;
    border-radius: 8px;
    border: none;
    background: #134f88;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    svg {
        width: 14px;
        height: 14px;
        stroke: #fff;
    }
}
.qty-cancel {
    width: 30px;
    height: 30px;
    border-radius: 8px;
    border: 1px solid var(--vh-border);
    background: #fff;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    svg {
        width: 13px;
        height: 13px;
        stroke: var(--vh-text3);
    }
}

/* RFQ discount box */
.rfq-discount-box {
    background: linear-gradient(135deg, #fffbeb, #fff9f0);
    border: 1.5px solid rgba(180, 83, 9, 0.2);
    border-radius: 12px;
    padding: 14px 16px;
    margin-bottom: 14px;
}
.rfq-label {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 11.5px;
    font-weight: 700;
    color: #b45309;
    margin-bottom: 10px;
}
.rfq-discount-row {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 8px;
}
.rfq-d-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    min-width: 60px;
}
.rfq-d-label {
    font-size: 10px;
    font-weight: 700;
    color: var(--vh-text3);
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-bottom: 3px;
}
.rfq-d-val {
    font-family: 'DM Mono', monospace;
    font-size: 18px;
    font-weight: 700;
    color: var(--vh-text2);
    &.suggested {
        color: #0aa96a;
        font-size: 22px;
    }
    &.win {
        color: #134f88;
        font-size: 15px;
    }
}
.rfq-arrow {
    font-size: 18px;
    color: var(--vh-text3);
    padding: 0 4px;
    margin-top: 10px;
}
.rfq-note {
    font-size: 12px;
    color: var(--vh-text2);
    line-height: 1.5;
    border-top: 1px solid rgba(180, 83, 9, 0.12);
    padding-top: 8px;
}

/* Transitions */
.card-list-enter-active,
.card-list-leave-active {
    transition: all 0.4s;
}
.card-list-enter,
.card-list-leave-to {
    opacity: 0;
    transform: translateY(10px);
}
.card-list-leave-active {
    position: absolute;
    width: 100%;
}

/* Empty state */
.ai-empty {
    text-align: center;
    padding: 48px 24px;
    background: var(--vh-card);
    border: 1px dashed var(--vh-border);
    border-radius: 14px;
}

/* Evidence panel */
.ai-evidence {
    background: var(--vh-card);
    border: 1px solid var(--vh-border);
    border-radius: 14px;
    padding: 20px;
    box-shadow: var(--vh-shadow-sm);
    position: sticky;
    top: 24px;
}
.ev-placeholder {
    opacity: 0.7;
}
.ev-title {
    font-size: 15px;
    font-weight: 700;
    color: var(--vh-text1);
    margin-bottom: 2px;
}
.ev-sub {
    font-size: 12px;
    color: var(--vh-text3);
    margin-bottom: 14px;
}
.ev-chart-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 6px;
}
.ev-chart-label {
    font-size: 12.5px;
    font-weight: 600;
    color: var(--vh-text2);
}
.ev-trend {
    display: flex;
    align-items: center;
    gap: 3px;
    font-size: 12px;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 20px;
    &.up {
        background: #fee8ea;
        color: #cf1020;
    }
    &.dn {
        background: #fef3c7;
        color: #b45309;
    }
}
.ev-chart {
    background: #f7f9fc;
    border-radius: 10px;
    padding: 8px;
    margin-bottom: 14px;
    overflow: hidden;
}
.ev-metrics {
    border: 1px solid var(--vh-border);
    border-radius: 10px;
    overflow: hidden;
}
.ev-metric-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 9px 13px;
    border-bottom: 1px solid #f2f4fb;
    font-size: 12.5px;
    &:last-child {
        border-bottom: none;
    }
}
.ev-m-label {
    color: var(--vh-text3);
    font-weight: 500;
}
.ev-m-val {
    color: var(--vh-text1);
    font-weight: 700;
}
.ev-section-title {
    font-size: 13px;
    font-weight: 700;
    color: var(--vh-text1);
    margin-bottom: 10px;
}
.ev-gauge-wrap {
    display: flex;
    align-items: center;
    gap: 14px;
}
.ev-risk-legend {
    display: flex;
    flex-direction: column;
    gap: 6px;
}
.ev-risk-item {
    display: flex;
    align-items: center;
    gap: 7px;
    font-size: 12px;
    color: var(--vh-text2);
}
.risk-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    flex-shrink: 0;
}

/* Issue timeline */
.issue-timeline {
    border: 1px solid var(--vh-border);
    border-radius: 10px;
    padding: 12px 14px;
}
.itl-title {
    font-size: 11px;
    font-weight: 700;
    color: var(--vh-text3);
    text-transform: uppercase;
    letter-spacing: 0.08em;
    margin-bottom: 10px;
}
.itl-row {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-bottom: 10px;
    &:last-child {
        margin-bottom: 0;
    }
}
.itl-dot {
    width: 9px;
    height: 9px;
    border-radius: 50%;
    flex-shrink: 0;
    margin-top: 3px;
    background: var(--vh-border);
    &.open {
        background: #cf1020;
    }
    &.breach {
        background: #cf1020;
        box-shadow: 0 0 0 3px rgba(207, 16, 32, 0.15);
    }
    &.escalate {
        background: #7c3aed;
    }
    &.info {
        background: #134f88;
    }
}
.itl-event {
    font-size: 12.5px;
    color: var(--vh-text1);
    font-weight: 500;
}
.itl-time {
    font-size: 11px;
    color: var(--vh-text3);
    margin-top: 1px;
}
.resolution-box {
    background: #f0fbf6;
    border: 1px solid #b7edd6;
    border-radius: 10px;
    padding: 12px 14px;
    font-size: 12.5px;
    color: #0f5c3a;
    line-height: 1.6;
}
</style>
