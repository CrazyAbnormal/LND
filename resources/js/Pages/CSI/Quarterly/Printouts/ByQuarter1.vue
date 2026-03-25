<script setup>
import { computed } from 'vue';

const props = defineProps({
    data: {
        type: Object,
        default: () => ({}),
    },
    form: {
        type: Object,
        default: () => ({}),
    },
});

const sumBy = (rows, key) => rows.reduce((total, row) => total + (Number(row[key]) || 0), 0);
const asArray = (value) => (Array.isArray(value) ? value : []);
const formatPercent = (value) => `${Number(value) || 0}%`;
const topBy = (rows, key = 'count') => {
    if (!rows.length) {
        return null;
    }
    return rows.reduce((best, row) => {
        const current = Number(row[key]) || 0;
        const bestValue = Number(best?.[key]) || 0;
        return current > bestValue ? row : best;
    }, rows[0]);
};

const externalTotals = computed(() => {
    const rows = Array.isArray(props.data.external_service_stats) ? props.data.external_service_stats : [];
    return {
        responses: sumBy(rows, 'responses'),
        transactions: sumBy(rows, 'transactions'),
    };
});

const internalTotals = computed(() => {
    const rows = Array.isArray(props.data.internal_service_stats) ? props.data.internal_service_stats : [];
    return {
        responses: sumBy(rows, 'responses'),
        transactions: sumBy(rows, 'transactions'),
    };
});

const totalCustomers = computed(() => Number(props.data.total_customers) || 0);
const totalResponses = computed(() => externalTotals.value.responses + internalTotals.value.responses);
const totalTransactions = computed(() => externalTotals.value.transactions + internalTotals.value.transactions);

const servicesSummary = computed(() => {
    const responses = totalResponses.value;
    const transactions = totalTransactions.value;
    if (responses === 0 && transactions === 0) {
        return 'No service responses or transactions were recorded for this period.';
    }
    const externalResponseShare = responses > 0 ? Math.round((externalTotals.value.responses / responses) * 100) : 0;
    const internalResponseShare = responses > 0 ? Math.round((internalTotals.value.responses / responses) * 100) : 0;
    return `A total of ${responses} responses and ${transactions} transactions were recorded. External services contributed ${externalTotals.value.responses} responses (${externalResponseShare}%), while internal services contributed ${internalTotals.value.responses} responses (${internalResponseShare}%).`;
});

const externalServiceNarrative = computed(() => {
    const rows = asArray(props.data.external_service_stats);
    if (!rows.length) {
        return 'No external services were recorded for this period.';
    }
    const topResponses = topBy(rows, 'responses');
    const topTransactions = topBy(rows, 'transactions');
    return `External services were led by ${topResponses?.service_name || 'N/A'} with ${topResponses?.responses ?? 0} responses and ${topTransactions?.service_name || 'N/A'} with ${topTransactions?.transactions ?? 0} transactions.`;
});

const internalServiceNarrative = computed(() => {
    const rows = asArray(props.data.internal_service_stats);
    if (!rows.length) {
        return 'No internal services were recorded for this period.';
    }
    const topResponses = topBy(rows, 'responses');
    const topTransactions = topBy(rows, 'transactions');
    return `Internal services were led by ${topResponses?.service_name || 'N/A'} with ${topResponses?.responses ?? 0} responses and ${topTransactions?.service_name || 'N/A'} with ${topTransactions?.transactions ?? 0} transactions.`;
});

const clientTypeNarrative = computed(() => {
    const rows = asArray(props.data.client_types);
    if (!rows.length || totalCustomers.value === 0) {
        return 'No client type records were captured for this period.';
    }
    const top = topBy(rows, 'count');
    const pct = totalCustomers.value > 0 ? Math.round((Number(top?.count) || 0) / totalCustomers.value * 100) : 0;
    return `Most clients were ${top?.label || 'Not Indicated'} (${top?.count ?? 0}, ${pct}%).`;
});

const ageGroupNarrative = computed(() => {
    const rows = asArray(props.data.age_groups);
    if (!rows.length || totalCustomers.value === 0) {
        return 'No age group records were captured for this period.';
    }
    const top = topBy(rows, 'count');
    const pct = totalCustomers.value > 0 ? Math.round((Number(top?.count) || 0) / totalCustomers.value * 100) : 0;
    return `The most represented age group was ${top?.label || 'Not Indicated'} (${top?.count ?? 0}, ${pct}%).`;
});

const sexNarrative = computed(() => {
    const rows = asArray(props.data.sexes);
    if (!rows.length || totalCustomers.value === 0) {
        return 'No sex-disaggregated records were captured for this period.';
    }
    const top = topBy(rows, 'count');
    const pct = totalCustomers.value > 0 ? Math.round((Number(top?.count) || 0) / totalCustomers.value * 100) : 0;
    return `Most respondents were ${top?.label || 'Not Indicated'} (${top?.count ?? 0}, ${pct}%).`;
});

const ccNarratives = computed(() => {
    const tables = asArray(props.data.cc_tables);
    return tables.map((table) => {
        const rows = asArray(table.rows);
        if (!rows.length || totalCustomers.value === 0) {
            return 'No CC responses were recorded for this period.';
        }
        const top = topBy(rows, 'count');
        const noAnswer = rows.find((row) => row.label === 'No Answer');
        const noAnswerText = noAnswer
            ? ` No Answer: ${noAnswer.count} (${noAnswer.percentage}%).`
            : '';
        return `Top response: ${top?.label || 'N/A'} (${top?.count ?? 0}, ${top?.percentage ?? 0}%).${noAnswerText}`;
    });
});

const sqdNarrative = computed(() => {
    const rows = asArray(props.data.sqd_rows);
    if (!rows.length) {
        return 'No SQD responses were recorded for this period.';
    }
    const top = topBy(rows, 'rating');
    const overall = props.data?.sqd_totals?.rating ?? 0;
    return `Overall SQD rating is ${formatPercent(overall)}. The highest-rated dimension was ${top?.label || 'N/A'} at ${formatPercent(top?.rating)}.`;
});

const externalRatingNarrative = computed(() => {
    const rows = asArray(props.data.external_service_ratings);
    if (!rows.length) {
        return 'No external service ratings were recorded for this period.';
    }
    const rated = rows.filter((row) => row.rating !== null && row.rating !== undefined);
    if (!rated.length) {
        return 'External services have no computed ratings for this period.';
    }
    const top = topBy(rated, 'rating');
    const low = rated.reduce((best, row) => (Number(row.rating) < Number(best?.rating) ? row : best), rated[0]);
    return `Highest external rating: ${top?.service_name || 'N/A'} (${formatPercent(top?.rating)}). Lowest external rating: ${low?.service_name || 'N/A'} (${formatPercent(low?.rating)}).`;
});

const internalRatingNarrative = computed(() => {
    const rows = asArray(props.data.internal_service_ratings);
    if (!rows.length) {
        return 'No internal service ratings were recorded for this period.';
    }
    const rated = rows.filter((row) => row.rating !== null && row.rating !== undefined);
    if (!rated.length) {
        return 'Internal services have no computed ratings for this period.';
    }
    const top = topBy(rated, 'rating');
    const low = rated.reduce((best, row) => (Number(row.rating) < Number(best?.rating) ? row : best), rated[0]);
    return `Highest internal rating: ${top?.service_name || 'N/A'} (${formatPercent(top?.rating)}). Lowest internal rating: ${low?.service_name || 'N/A'} (${formatPercent(low?.rating)}).`;
});
</script>

<template>
    <div class="print-id print">
        <div style="text-align:center; margin-bottom: 12px;">
            <div style="display:flex;justify-content:center;align-items:center; gap:10px;">
                <img
                    style="width:52px; height:52px" 
                    src="../../../../../../public/images/dar-logo.svg" 
                    alt="DAR">
                <div>
                    <div style="font-size: 16px; font-weight: 700;">DEPARTMENT OF AGRARIAN REFORM</div>
                    <div style="font-size: 14px;">ZAMBOANGA DEL SUR PROVINCIAL OFFICE</div>
                </div>
            </div>
            <div style="margin-top: 12px; font-size: 15px; font-weight: 700;">
                CUSTOMER SATISFACTION FEEDBACK SUMMARY REPORT
            </div>
            <div style="margin-top: 4px; font-size: 13px;">
                <span>For </span>
                <u><span>{{ form.selected_quarter }}</span> {{ form.selected_year }}</u>
            </div>
        </div>

        <div style="margin-top: 20px; font-size: 12px; line-height: 1.5;">
            <div style="font-weight: 700; margin-bottom: 6px;">I. Overview</div>
            <p>
                Client satisfaction surveys were conducted by the Department of Agrarian Reform (DAR) Provincial Office of Zamboanga del Sur
                for the period indicated above. This initiative evaluates the effectiveness and efficiency of the office's services. The evaluation
                focuses on client feedback across eight key Service Quality Dimensions (SQDs): Responsiveness, Assurance, Reliability, Integrity,
                Communication, Access & Facilities, Costs, and Outcome.
            </p>
        </div>

        <div style="margin-top: 18px; font-size: 12px;">
            <div style="font-weight: 700; margin-bottom: 6px;">IV. Data and Interpretation</div>
            <div style="font-weight: 600; margin-bottom: 6px;">A. Services Covered</div>
            <p style="margin: 0 0 8px 0;">{{ servicesSummary }}</p>

            <div v-if="Array.isArray(data.external_service_stats) && data.external_service_stats.length" style="margin-top: 10px;">
                <div style="font-size: 13px; font-weight: bold; margin-bottom: 5px;">External Services</div>
                <p style="margin: 0 0 6px 0;">{{ externalServiceNarrative }}</p>
                <table style="font-size: 12px; width:100%; border: 1px solid #333; border-collapse: collapse;">
                    <thead>
                        <tr>
                            <th style="width: 40px; border: 1px solid #333; padding: 3px;">#</th>
                            <th style="border: 1px solid #333; padding: 3px; text-align:left;">Services</th>
                            <th style="border: 1px solid #333; padding: 3px; text-align:right;">Responses</th>
                            <th style="border: 1px solid #333; padding: 3px; text-align:right;">Transactions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(service, index) in data.external_service_stats" :key="service.id">
                            <td style="border: 1px solid #333; padding: 3px;">{{ index + 1 }}</td>
                            <td style="border: 1px solid #333; padding: 3px;">{{ service.service_name }}</td>
                            <td style="border: 1px solid #333; padding: 3px; text-align:right;">{{ service.responses }}</td>
                            <td style="border: 1px solid #333; padding: 3px; text-align:right;">{{ service.transactions }}</td>
                        </tr>
                        <tr style="font-weight: 700;">
                            <td colspan="2" style="border: 1px solid #333; padding: 3px; text-align:right;">EXTERNAL SERVICE OVERALL</td>
                            <td style="border: 1px solid #333; padding: 3px; text-align:right;">{{ externalTotals.responses }}</td>
                            <td style="border: 1px solid #333; padding: 3px; text-align:right;">{{ externalTotals.transactions }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div v-else-if="Array.isArray(data.external_service_stats)" style="font-size: 12px; margin-top: 8px;">
                No external services found.
            </div>

            <div v-if="Array.isArray(data.internal_service_stats) && data.internal_service_stats.length" style="margin-top: 14px;">
                <div style="font-size: 13px; font-weight: bold; margin-bottom: 5px;">Internal Services</div>
                <p style="margin: 0 0 6px 0;">{{ internalServiceNarrative }}</p>
                <table style="font-size: 12px; width:100%; border: 1px solid #333; border-collapse: collapse;">
                    <thead>
                        <tr>
                            <th style="width: 40px; border: 1px solid #333; padding: 3px;">#</th>
                            <th style="border: 1px solid #333; padding: 3px; text-align:left;">Services</th>
                            <th style="border: 1px solid #333; padding: 3px; text-align:right;">Responses</th>
                            <th style="border: 1px solid #333; padding: 3px; text-align:right;">Transactions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(service, index) in data.internal_service_stats" :key="service.id">
                            <td style="border: 1px solid #333; padding: 3px;">{{ index + 1 }}</td>
                            <td style="border: 1px solid #333; padding: 3px;">{{ service.service_name }}</td>
                            <td style="border: 1px solid #333; padding: 3px; text-align:right;">{{ service.responses }}</td>
                            <td style="border: 1px solid #333; padding: 3px; text-align:right;">{{ service.transactions }}</td>
                        </tr>
                        <tr style="font-weight: 700;">
                            <td colspan="2" style="border: 1px solid #333; padding: 3px; text-align:right;">INTERNAL SERVICE OVERALL</td>
                            <td style="border: 1px solid #333; padding: 3px; text-align:right;">{{ internalTotals.responses }}</td>
                            <td style="border: 1px solid #333; padding: 3px; text-align:right;">{{ internalTotals.transactions }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div v-else-if="Array.isArray(data.internal_service_stats)" style="font-size: 12px; margin-top: 8px;">
                No internal services found.
            </div>
        </div>

        <div style="margin-top: 22px; font-size: 12px;">
            <div style="font-weight: 600; margin-bottom: 6px;">B. Demographic Profile</div>

            <div style="margin-top: 6px;">
                <div style="font-size: 13px; font-weight: bold; margin-bottom: 5px;">Type of Client Served</div>
                <p style="margin: 0 0 6px 0;">{{ clientTypeNarrative }}</p>
                <table style="font-size: 12px; width:100%; border: 1px solid #333; border-collapse: collapse;">
                    <tbody>
                        <tr v-for="row in data.client_types" :key="row.label">
                            <td style="border: 1px solid #333; padding: 3px;">{{ row.label }}</td>
                            <td style="border: 1px solid #333; padding: 3px; text-align:right;">{{ row.count }}</td>
                        </tr>
                        <tr style="font-weight: 700;">
                            <td style="border: 1px solid #333; padding: 3px;">Total</td>
                            <td style="border: 1px solid #333; padding: 3px; text-align:right;">{{ totalCustomers }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 12px;">
                <div style="font-size: 13px; font-weight: bold; margin-bottom: 5px;">Age Group</div>
                <p style="margin: 0 0 6px 0;">{{ ageGroupNarrative }}</p>
                <table style="font-size: 12px; width:100%; border: 1px solid #333; border-collapse: collapse;">
                    <tbody>
                        <tr v-for="row in data.age_groups" :key="row.label">
                            <td style="border: 1px solid #333; padding: 3px;">{{ row.label }}</td>
                            <td style="border: 1px solid #333; padding: 3px; text-align:right;">{{ row.count }}</td>
                        </tr>
                        <tr style="font-weight: 700;">
                            <td style="border: 1px solid #333; padding: 3px;">Total</td>
                            <td style="border: 1px solid #333; padding: 3px; text-align:right;">{{ totalCustomers }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 12px;">
                <div style="font-size: 13px; font-weight: bold; margin-bottom: 5px;">Sex Disaggregation</div>
                <p style="margin: 0 0 6px 0;">{{ sexNarrative }}</p>
                <table style="font-size: 12px; width:100%; border: 1px solid #333; border-collapse: collapse;">
                    <tbody>
                        <tr v-for="row in data.sexes" :key="row.label">
                            <td style="border: 1px solid #333; padding: 3px;">{{ row.label }}</td>
                            <td style="border: 1px solid #333; padding: 3px; text-align:right;">{{ row.count }}</td>
                        </tr>
                        <tr style="font-weight: 700;">
                            <td style="border: 1px solid #333; padding: 3px;">Total</td>
                            <td style="border: 1px solid #333; padding: 3px; text-align:right;">{{ totalCustomers }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div style="margin-top: 22px; font-size: 12px;">
            <div style="font-weight: 600; margin-bottom: 6px;">C. Count of CC and SQD Results</div>
            <div v-for="(table, index) in data.cc_tables" :key="table.title" style="margin-top: 10px;">
                <div style="font-size: 13px; font-weight: bold; margin-bottom: 5px;">{{ table.title }}</div>
                <p style="margin: 0 0 6px 0;">{{ ccNarratives[index] }}</p>
                <table style="font-size: 12px; width:100%; border: 1px solid #333; border-collapse: collapse;">
                    <thead>
                        <tr>
                            <th style="border: 1px solid #333; padding: 3px; text-align:left;">Item</th>
                            <th style="border: 1px solid #333; padding: 3px; text-align:right;">Responses</th>
                            <th style="border: 1px solid #333; padding: 3px; text-align:right;">Percentage</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="row in table.rows" :key="row.label">
                            <td style="border: 1px solid #333; padding: 3px;">{{ row.label }}</td>
                            <td style="border: 1px solid #333; padding: 3px; text-align:right;">{{ row.count }}</td>
                            <td style="border: 1px solid #333; padding: 3px; text-align:right;">{{ row.percentage }}%</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div style="margin-top: 22px; font-size: 12px;">
            <div style="font-weight: 600; margin-bottom: 6px;">D. Overall SQD</div>
            <p style="margin: 0 0 6px 0;">{{ sqdNarrative }}</p>
            <table style="font-size: 12px; width:100%; border: 1px solid #333; border-collapse: collapse;">
                <thead>
                    <tr>
                        <th style="border: 1px solid #333; padding: 3px; text-align:left;">Service Quality Dimensions</th>
                        <th style="border: 1px solid #333; padding: 3px; text-align:right;">Strongly Disagree</th>
                        <th style="border: 1px solid #333; padding: 3px; text-align:right;">Disagree</th>
                        <th style="border: 1px solid #333; padding: 3px; text-align:right;">Neither</th>
                        <th style="border: 1px solid #333; padding: 3px; text-align:right;">Agree</th>
                        <th style="border: 1px solid #333; padding: 3px; text-align:right;">Strongly Agree</th>
                        <th style="border: 1px solid #333; padding: 3px; text-align:right;">N/A</th>
                        <th style="border: 1px solid #333; padding: 3px; text-align:right;">Responses</th>
                        <th style="border: 1px solid #333; padding: 3px; text-align:right;">Rating</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="row in data.sqd_rows" :key="row.label">
                        <td style="border: 1px solid #333; padding: 3px;">{{ row.label }}</td>
                        <td style="border: 1px solid #333; padding: 3px; text-align:right;">{{ row.strongly_disagree }}</td>
                        <td style="border: 1px solid #333; padding: 3px; text-align:right;">{{ row.disagree }}</td>
                        <td style="border: 1px solid #333; padding: 3px; text-align:right;">{{ row.neither }}</td>
                        <td style="border: 1px solid #333; padding: 3px; text-align:right;">{{ row.agree }}</td>
                        <td style="border: 1px solid #333; padding: 3px; text-align:right;">{{ row.strongly_agree }}</td>
                        <td style="border: 1px solid #333; padding: 3px; text-align:right;">{{ row.na }}</td>
                        <td style="border: 1px solid #333; padding: 3px; text-align:right;">{{ row.responses }}</td>
                        <td style="border: 1px solid #333; padding: 3px; text-align:right;">{{ row.rating }}%</td>
                    </tr>
                    <tr style="font-weight: 700;">
                        <td style="border: 1px solid #333; padding: 3px;">TOTAL</td>
                        <td style="border: 1px solid #333; padding: 3px; text-align:right;">{{ data.sqd_totals.strongly_disagree }}</td>
                        <td style="border: 1px solid #333; padding: 3px; text-align:right;">{{ data.sqd_totals.disagree }}</td>
                        <td style="border: 1px solid #333; padding: 3px; text-align:right;">{{ data.sqd_totals.neither }}</td>
                        <td style="border: 1px solid #333; padding: 3px; text-align:right;">{{ data.sqd_totals.agree }}</td>
                        <td style="border: 1px solid #333; padding: 3px; text-align:right;">{{ data.sqd_totals.strongly_agree }}</td>
                        <td style="border: 1px solid #333; padding: 3px; text-align:right;">{{ data.sqd_totals.na }}</td>
                        <td style="border: 1px solid #333; padding: 3px; text-align:right;">{{ data.sqd_totals.responses }}</td>
                        <td style="border: 1px solid #333; padding: 3px; text-align:right;">{{ data.sqd_totals.rating }}%</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div style="margin-top: 22px; font-size: 12px;">
            <div style="font-weight: 600; margin-bottom: 6px;">E. Average Score per Service</div>

            <div v-if="Array.isArray(data.external_service_ratings) && data.external_service_ratings.length" style="margin-top: 8px;">
                <div style="font-size: 13px; font-weight: bold; margin-bottom: 5px;">External Services</div>
                <p style="margin: 0 0 6px 0;">{{ externalRatingNarrative }}</p>
                <table style="font-size: 12px; width:100%; border: 1px solid #333; border-collapse: collapse;">
                    <thead>
                        <tr>
                            <th style="width: 40px; border: 1px solid #333; padding: 3px;">#</th>
                            <th style="border: 1px solid #333; padding: 3px; text-align:left;">Services</th>
                            <th style="border: 1px solid #333; padding: 3px; text-align:right;">Overall Rating</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(service, index) in data.external_service_ratings" :key="service.id">
                            <td style="border: 1px solid #333; padding: 3px;">{{ index + 1 }}</td>
                            <td style="border: 1px solid #333; padding: 3px;">{{ service.service_name }}</td>
                            <td style="border: 1px solid #333; padding: 3px; text-align:right;">{{ service.rating === null ? 'N/A' : service.rating + '%' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div v-else-if="Array.isArray(data.external_service_ratings)" style="font-size: 12px; margin-top: 8px;">
                No external service ratings found.
            </div>

            <div v-if="Array.isArray(data.internal_service_ratings) && data.internal_service_ratings.length" style="margin-top: 12px;">
                <div style="font-size: 13px; font-weight: bold; margin-bottom: 5px;">Internal Services</div>
                <p style="margin: 0 0 6px 0;">{{ internalRatingNarrative }}</p>
                <table style="font-size: 12px; width:100%; border: 1px solid #333; border-collapse: collapse;">
                    <thead>
                        <tr>
                            <th style="width: 40px; border: 1px solid #333; padding: 3px;">#</th>
                            <th style="border: 1px solid #333; padding: 3px; text-align:left;">Services</th>
                            <th style="border: 1px solid #333; padding: 3px; text-align:right;">Overall Rating</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(service, index) in data.internal_service_ratings" :key="service.id">
                            <td style="border: 1px solid #333; padding: 3px;">{{ index + 1 }}</td>
                            <td style="border: 1px solid #333; padding: 3px;">{{ service.service_name }}</td>
                            <td style="border: 1px solid #333; padding: 3px; text-align:right;">{{ service.rating === null ? 'N/A' : service.rating + '%' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div v-else-if="Array.isArray(data.internal_service_ratings)" style="font-size: 12px; margin-top: 8px;">
                No internal service ratings found.
            </div>
        </div>
    </div>
</template>
