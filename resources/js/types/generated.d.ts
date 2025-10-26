declare namespace App.Data.Logbook {
    export type LogbookData = {
        id: any | number;
        date: string | null;
        additional_notes: string | null;
        created_at: string | null;
        updated_at: string | null;
        technician: any;
        work_location: any;
        shift: any;
        work_details: any;
        evidences: any;
        digital_photos: any;
        media_social_photos: any;
    };
}
declare namespace App.Data.LogbookDigitalPhoto {
    export type LogbookDigitalPhotoData = {
        id: any | number;
        filepath: string | null;
        filename: string | null;
        url: string | null;
        created_at: string | null;
        updated_at: string | null;
        logbook: any;
    };
}
declare namespace App.Data.LogbookEvidence {
    export type LogbookEvidenceData = {
        id: any | number;
        filepath: string | null;
        filename: string | null;
        url: string | null;
        created_at: string | null;
        updated_at: string | null;
        logbook: any;
    };
}
declare namespace App.Data.LogbookMediaSocialPhoto {
    export type LogbookMediaSocialPhotoData = {
        id: any | number;
        filepath: string | null;
        filename: string | null;
        url: string | null;
        created_at: string | null;
        updated_at: string | null;
        logbook: any;
    };
}
declare namespace App.Data.LogbookWorkDetail {
    export type LogbookWorkDetailData = {
        id: any | number;
        description: string | null;
        created_at: string | null;
        updated_at: string | null;
        logbook: any;
    };
}
declare namespace App.Data.Shift {
    export type ShiftData = {
        id: any | number;
        work_location_id: number;
        name: string | null;
        start_time: string | null;
        end_time: string | null;
        start_time_label: string | null;
        end_time_label: string | null;
        time_range_label: string | null;
        created_at: string | null;
        updated_at: string | null;
    };
}
declare namespace App.Data.User {
    export type UserData = {
        id: any | number;
        name: string | null;
        email: string | null;
        role: string | null;
        created_at: string | null;
        updated_at: string | null;
    };
}
declare namespace App.Data.WorkLocation {
    export type WorkLocationData = {
        id: any | number;
        name: string | null;
        shifts_count: any | number;
        shifts: any;
        created_at: string | null;
        updated_at: string | null;
    };
}
declare namespace App.Support {
    export enum RoleEnum {
        SuperAdmin = 'SuperAdmin',
        Admin = 'Admin',
        Employee = 'Employee',
    }
}
